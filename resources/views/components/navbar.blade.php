<nav class="navbar navbar-expand-lg bg-dark border-bottom shadow" data-bs-theme="dark">
  <div class="container-fluid d-flex justify-contet-center align-items-center">
    <a class="navbar-brand" href="{{ route('homepage') }}"><img src="favicon.ico" alt="Logo del sito" class="img-fluid logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item">
          <a class="nav-link text-uppercase text-or fw-bold fs-5 ms-5 ms-md-0" aria-current="page" href="{{ route('homepage') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-uppercase text-or fw-bold fs-5 ms-5" href="{{ route('contactUs') }}">Contact Us</a>
        </li>
      </ul>
    </div>
  </div>
</nav>