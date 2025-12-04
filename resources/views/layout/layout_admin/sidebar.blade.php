<div
          class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary"
        >
          <div
            class="offcanvas-md offcanvas-end bg-body-tertiary"
            tabindex="-1"
            id="sidebarMenu"
            aria-labelledby="sidebarMenuLabel"
          >
            <div class="offcanvas-header">
              <h5 class="offcanvas-title" id="sidebarMenuLabel">
                Company name
              </h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="offcanvas"
                data-bs-target="#sidebarMenu"
                aria-label="Close"
              ></button>
            </div>
            <div
              class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto"
            >
              <ul class="nav flex-column">
                <li class="nav-item">
                  <a
                    class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin') ? 'active' : '' }}"
                    aria-current="page"
                    href="{{url('/admin')}}"
                  >
                    <svg class="bi" aria-hidden="true">
                      <use xlink:href="#house-fill"></use>
                    </svg>
                    Dashboard
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('mahasiswa') ? 'active' : '' }}" href="{{url('/mahasiswa')}}">
                    <svg class="bi" aria-hidden="true">
                      <use xlink:href="#people"></use>
                    </svg>
                    Mahasiswa
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('pegawai') ? 'active' : '' }}" href="{{url('/pegawai')}}">
                    <svg class="bi" aria-hidden="true">
                      <use xlink:href="#people"></use>
                    </svg>
                    Pegawai
                  </a>
                </li>
                  <li class="nav-item">
                  <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('upload') ? 'active' : '' }}" href="{{url('/upload')}}">
                    <svg class="bi" aria-hidden="true">
                      <use xlink:href="#people"></use>
                    </svg>
                    Upload FIle
                  </a>
                </li>
                  <li class="nav-item">
                  <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('products') ? 'active' : '' }}" href="{{url('/products')}}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16">
                      <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                    </svg>
                    Produk
                  </a>
                </li>
              </ul>
              <hr class="my-3" />
              <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                  <a class="nav-link d-flex align-items-center gap-2" href="#">
                    <svg class="bi" aria-hidden="true">
                      <use xlink:href="#gear-wide-connected"></use>
                    </svg>
                    Settings
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link d-flex align-items-center gap-2" href="{{url('/logout')}}">
                    <svg class="bi" aria-hidden="true">
                      <use xlink:href="#door-closed"></use>
                    </svg>
                    Sign out
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>