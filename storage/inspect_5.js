
    // Wait for jQuery to be available before loading DataTables
    function waitForjQuery(callback, maxAttempts = 100) {
      let attempts = 0;

      function checkjQuery() {
        attempts++;

        if (typeof window.jQuery !== 'undefined' && typeof window.$ !== 'undefined' && window.jQuery.fn) {
          console.log('jQuery is available, loading DataTables...');
          callback();
        } else if (attempts < maxAttempts) {
          console.log('Waiting for jQuery... attempt', attempts);
          setTimeout(checkjQuery, 100);
        } else {
          console.error('jQuery not available after', maxAttempts, 'attempts');
          alert('jQuery is not available. DataTables will not work.');
          return;
        }
      }

      checkjQuery();
    }

    // Load DataTables scripts in sequence to ensure proper loading
    function loadScript(src, callback) {
      const script = document.createElement('script');
      script.type = 'text/javascript';
      script.src = src;
      script.onload = callback;
      script.onerror = function () {
        console.error('Failed to load script:', src);
        if (callback) callback();
      };
      document.head.appendChild(script);
    }

    // Wait for jQuery, then load DataTables scripts in order
    waitForjQuery(function () {
      loadScript('https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js', function () {
        console.log('DataTables core loaded');
        loadScript('https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js', function () {
          console.log('DataTables responsive loaded');
          loadScript('https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js', function () {
            console.log('DataTables buttons loaded');
            loadScript('https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js', function () {
              console.log('JSZip loaded');
              loadScript('https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js', function () {
                console.log('DataTables HTML5 export loaded');
                // All DataTables scripts loaded
                window.dataTablesLoaded = true;
              });
            });
          });
        });
      });
    });

    function applyProjectsThemeClass() {
  const bodyBg = window.getComputedStyle(document.body).backgroundColor;

  const isDark =
    bodyBg.includes('13') ||
    bodyBg.includes('15') ||
    bodyBg.includes('16') ||
    bodyBg.includes('rgb(10') ||
    bodyBg.includes('rgb(15') ||
    document.body.className.toLowerCase().includes('dark') ||
    document.documentElement.className.toLowerCase().includes('dark');

  document.documentElement.classList.toggle('pms-dark-mode', isDark);
}

applyProjectsThemeClass();

const themeObserver = new MutationObserver(applyProjectsThemeClass);
themeObserver.observe(document.documentElement, { attributes: true });
themeObserver.observe(document.body, { attributes: true });
  