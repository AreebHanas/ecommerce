<footer class="site-footer bg-dark text-white py-3 mt-auto shadow-lg">
  <div class="container text-center">
    <p class="mb-0">&copy; {{ date('Y') }} My Shop. All rights reserved.</p>
  </div>
</footer>

<style>
  body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
  }

  main {
      flex: 1;
  }

  .site-footer {
      background: linear-gradient(135deg, #1a1a1a, #2c2c2c);
      border-top: 1px solid rgba(255, 255, 255, 0.1);
  }

  .site-footer p {
      color: #aaa;
      font-size: 0.9rem;
      letter-spacing: 0.5px;
  }

  .site-footer p:hover {
      color: #fff;
      text-shadow: 0 0 6px rgba(255, 255, 255, 0.7);
  }
</style>
