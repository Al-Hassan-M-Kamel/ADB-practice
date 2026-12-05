<nav class="topnav" aria-label="Main">
    <div class="container bar">

      <a class="logo" href="#" aria-label="Home">
        <!-- placeholder logo: replace with your own -->
        <svg viewBox="0 0 32 32" fill="none" stroke="#6d74f5" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M3 12c4-6 8-6 13 0s9 6 13 0"/>
          <path d="M3 22c4-6 8-6 13 0s9 6 13 0"/>
        </svg>
      </a>

      <div class="links" id="links">
        <!-- the current page gets aria-current="page" (set it from PHP) -->
        <a href="./" aria-current="<?= urls('/OAPP/') ? 'page' : ''?>">Home</a>
        <a href="./products" aria-current="<?= urls('/OAPP/products') ? 'page' : ''?>">Products</a>
        <a href="./orders" aria-current="<?= urls('/OAPP/orders') ? 'page' : ''?>">Orders</a>
        <a href="./contact" aria-current="<?= urls('/OAPP/contact') ? 'page' : ''?>">Contact Us</a>
        <a href="./customers" aria-current="<?= urls('/OAPP/customers') ? 'page' : ''?>">Customers</a>
      </div>

      <div class="actions">
        <button class="icon-btn" type="button" aria-label="View notifications">
          <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
          </svg>
        </button>

        <button class="avatar" type="button" aria-label="Open user menu">
          <!-- placeholder avatar: replace with an <img> -->
          <svg viewBox="0 0 32 32" aria-hidden="true">
            <circle cx="16" cy="12" r="5.5" fill="#d1d5db"/>
            <path d="M4 32c1-8 6-11 12-11s11 3 12 11z" fill="#d1d5db"/>
          </svg>
        </button>

        <button class="icon-btn menu-btn" id="menu-btn" type="button" aria-expanded="false" aria-controls="links" aria-label="Toggle main menu">
          <svg class="open" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
          </svg>
          <svg class="close" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

    </div>
  </nav>