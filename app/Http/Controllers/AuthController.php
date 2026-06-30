<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Section;
use App\Models\Title;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;



class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        $divisions = Division::with(['sections' => function ($query) {
            $query->active()->orderBy('name');
        }])->active()->orderBy('name')->get();

        $divisionSectionData = $divisions->map(function ($division) {
            return [
                'id' => $division->id,
                'sections' => $division->sections->map(function ($section) {
                    return [
                        'id' => $section->id,
                        'name' => $section->name,
                    ];
                })->values()->all(),
            ];
        })->values()->all();

        $titles = Title::active()->ranks()->orderedByHierarchy()->get();
        $sections = Section::active()->get();

        $rankDefinitions = [
            ['name' => 'POLICE GENERAL', 'abbreviation' => 'PGEN'],
            ['name' => 'POLICE LIEUTENANT GENERAL', 'abbreviation' => 'PLTGEN'],
            ['name' => 'POLICE MAJOR GENERAL', 'abbreviation' => 'PMGEN'],
            ['name' => 'POLICE BRIGADIER GENERAL', 'abbreviation' => 'PBGEN'],
            ['name' => 'POLICE COLONEL', 'abbreviation' => 'PCOL'],
            ['name' => 'POLICE LIEUTENANT COLONEL', 'abbreviation' => 'PLTCOL'],
            ['name' => 'POLICE MAJOR', 'abbreviation' => 'PMAJ'],
            ['name' => 'POLICE CAPTAIN', 'abbreviation' => 'PCPT'],
            ['name' => 'POLICE LIEUTENANT', 'abbreviation' => 'PLT'],
            ['name' => 'Police Executive Master Sergeant', 'abbreviation' => 'PEMS'],
            ['name' => 'Police Chief Master Sergeant', 'abbreviation' => 'PCMS'],
            ['name' => 'Police Senior Master Sergeant', 'abbreviation' => 'PSMS'],
            ['name' => 'Police Master Sergeant', 'abbreviation' => 'PMSg'],
            ['name' => 'Police Staff Sergeant', 'abbreviation' => 'PSSg'],
            ['name' => 'Police Corporal', 'abbreviation' => 'PCpl'],
            ['name' => 'Patrolman/Patrolwoman', 'abbreviation' => 'Pat'],
            ['name' => 'NON-UNIFORMED PERSONNEL', 'abbreviation' => 'NUP'],
        ];

        collect($rankDefinitions)->each(function ($rankDefinition, $index) {
            Title::updateOrCreate(
                ['name' => $rankDefinition['name']],
                [
                    'abbreviation' => $rankDefinition['abbreviation'],
                    'description' => null,
                    'hierarchy_level' => $index + 1,
                    'is_active' => true,
                    'is_rank' => true,
                ]
            );
        });

        return view('auth.register', compact('divisions', 'divisionSectionData', 'titles', 'sections'));
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Your account is inactive. Please contact an administrator.',
                ])->withInput($request->only('email'));
            }

            if (!$user->isAssignedUser()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Your account is not assigned to a title/role yet. Please contact an administrator.',
                ])->withInput($request->only('email'));
            }

           return redirect()->route('showQRCode');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'rank_id' => 'required|exists:titles,id',
            'division_id' => 'required|exists:divisions,id',
            'section_id' => 'nullable|exists:sections,id',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'rank_id' => $request->rank_id,
            'section_id' => $request->section_id,
            'division_id' => $request->division_id,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('showQRCode');
    }

    public function getSectionsByDivision($divisionId)
    {
        $sections = Section::active()
            ->where('division_id', $divisionId)
            ->get(['id', 'name']);
        
        return response()->json($sections);
    }

    public function showQRCode()
{
    $google2fa = app('pragmarx.google2fa');

    $user = Auth::user();

    if (!$user) {
        return redirect()->route('login');
    }

    if (!$user->google2fa) {
        $user->google2fa = $google2fa->generateSecretKey();
        $user->isBound = 0;
        $user->save();
    }

    $QR_Image = $google2fa->getQRCodeInline(
        config('app.name'),
        $user->email,
        $user->google2fa
    );

   return view('auth.2fa', [
    'QR_Image' => $QR_Image
]);
}

public function postLogin2FA(Request $request)
{
    $request->validate([
        'login_otp' => 'required|digits:6'
    ]);

    $google2fa = app('pragmarx.google2fa');
    $user = Auth::user();

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Session expired. Please login again.',
            'redirect_url' => route('login')
        ], 401);
    }

    $valid = $google2fa->verifyKey($user->google2fa, $request->login_otp);

    if (!$valid) {
        return response()->json([
            'status' => 'error',
            'message' => 'Invalid verification code.'
        ], 401);
    }

    $user->isBound = 1;
$user->save();

session(['2fa_verified' => true]);

return response()->json([
        'status' => 'success',
        'message' => '2FA verified successfully.',
        'redirect_url' => url('/dashboard')
    ]);
}

    public function logout(Request $request)
    {       
        session()->forget('2fa_verified');
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
