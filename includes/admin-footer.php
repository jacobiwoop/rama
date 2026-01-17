    <footer class="mt-10 border-t border-border bg-card/60">
      <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-3">
          <div class="text-sm text-foreground/70">ANARA Admin • © <?php echo date('Y'); ?></div>
          <div class="text-xs text-foreground/50">Interface interne — cohérente avec le thème du site</div>
        </div>
      </div>
    </footer>

    <script>
    // Mobile hamburger menu toggle + overlay + animations + close on scroll
    (function(){
      var btn = document.getElementById('hamburger-btn');
      var nav = document.getElementById('main-nav');
      if(!btn || !nav) return;

      // Create overlay once
      var overlay = document.getElementById('mobile-overlay');
      if(!overlay){
        overlay = document.createElement('div');
        overlay.id = 'mobile-overlay';
        document.body.appendChild(overlay);
      }

      // Keep original icon to restore later
      var originalIcon = btn.innerHTML;
      var closeIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-6 h-6"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';

      var isOpen = false;
      function afterClose(){
        nav.classList.add('hidden');
        nav.classList.remove('mobile-visible');
      }
      function openMenu(){
        if(isOpen) return;
        isOpen = true;
        nav.classList.add('mobile-visible');
        nav.classList.remove('hidden');
        void nav.offsetHeight;
        nav.classList.add('mobile-open');
        overlay.classList.add('show');
        btn.setAttribute('aria-expanded', 'true');
        document.body.classList.add('menu-open');
        btn.innerHTML = closeIcon;
        window.addEventListener('scroll', onScrollClose, { passive: true });
      }
      function closeMenu(){
        if(!isOpen) return;
        isOpen = false;
        nav.classList.remove('mobile-open');
        overlay.classList.remove('show');
        btn.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('menu-open');
        btn.innerHTML = originalIcon;
        var done = false;
        function finish(){ if(done) return; done = true; afterClose(); }
        var t = setTimeout(finish, 280);
        var onEnd = function(e){ if(e.target !== nav) return; clearTimeout(t); nav.removeEventListener('transitionend', onEnd); finish(); };
        nav.addEventListener('transitionend', onEnd);
        window.removeEventListener('scroll', onScrollClose);
      }
      function toggleMenu(){ if(isOpen) closeMenu(); else openMenu(); }
      function onScrollClose(){ closeMenu(); }

      btn.setAttribute('aria-expanded','false');
      btn.addEventListener('click', function(e){ e.stopPropagation(); toggleMenu(); });
      overlay.addEventListener('click', closeMenu);
      nav.querySelectorAll('a').forEach(function(a){ a.addEventListener('click', closeMenu); });
      document.addEventListener('click', function(e){ if(!e.target.closest('header')){ closeMenu(); } });
      document.addEventListener('keydown', function(e){ if(e.key === 'Escape'){ closeMenu(); } });
    })();
    </script>
  </div>
  </body>
</html>
