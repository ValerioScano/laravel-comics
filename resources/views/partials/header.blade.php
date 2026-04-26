<nav class="navbar navbar-expand-lg bg-body-tertiary p-3">
    <div class="container-fluid d-flex justify-content-between">
    <a class="navbar-brand" href="#">
      <img src="{{Vite::asset("resources/img/dc-logo.png")}}" alt="logo" width="40" height="40">
    </a>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{route("homepage")}}">Homepage</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{route("comicpage")}}">Comicpage</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Pricing</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>