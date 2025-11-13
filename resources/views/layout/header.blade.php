    <div id="header">
      <div id="logo">
        <div id="logo_text">
          <!-- class="logo_colour", allows you to change the colour of the text -->
          <h1><a href="index.html">Prodi<span class="logo_colour">Informatika</span></a></h1>
          <h2>Universitas Matana</h2>
        </div>
      </div>
      <div id="menubar">
        <ul id="menu">
          <!-- put class="selected" in the li tag for the selected page - to highlight which page you're on -->
        <li class="selected"><a href="{{ url('/') }}">BERANDA</a></li>
        <li><a href="{{ url('/profil') }}">PROFIL</a></li>
        <li><a href="{{ url('/pendidikan') }}">PENDIDIKAN</a></li>
        <li><a href="{{ url('/riset') }}">RISET</a></li>
        <li><a href="{{ url('/mahasiswa') }}">MAHASISWA</a></li>
        <li><a href="{{ url('/lain') }}">LAIN-LAIN</a></li>
        </ul>
      </div>
    </div>