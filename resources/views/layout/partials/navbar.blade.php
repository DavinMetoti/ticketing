      <nav class="navbar navbar-vertical navbar-expand-lg">
        <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
          <!-- scrollbar removed-->
          <div class="navbar-vertical-content">
            <ul class="navbar-nav flex-column" id="navbarVerticalNav">
              @php
                $menuConfig = config('menu');
              @endphp
              
              @foreach($menuConfig as $sectionKey => $section)
                @if(count($section['items']) > 0)
                  @if($sectionKey !== 'menu')
                    <li class="nav-item">
                      <!-- label-->
                      <p class="navbar-vertical-label">{{ $section['title'] }}</p>
                      <hr class="navbar-vertical-line" />
                    </li>
                  @else
                    <p class="navbar-vertical-label">{{ $section['title'] }}</p>
                  @endif
                  
                  @foreach($section['items'] as $item)
                    <li class="nav-item {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                      @if(count($item['submenu']) > 0)
                        <!-- parent pages with submenu -->
                        <div class="nav-item-wrapper">
                          <a class="nav-link dropdown-indicator label-1" href="#nv-{{ Str::slug($item['title']) }}" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-{{ Str::slug($item['title']) }}">
                            <div class="d-flex align-items-center">
                              <div class="dropdown-indicator-icon-wrapper">
                                <span class="fas fa-caret-right dropdown-indicator-icon"></span>
                              </div>
                              <span class="nav-link-icon">
                                <span data-feather="{{ $item['icon'] }}"></span>
                              </span>
                              <span class="nav-link-text">{{ $item['title'] }}</span>
                            </div>
                          </a>
                          <div class="parent-wrapper label-1">
                            <ul class="nav collapse parent" data-bs-parent="#navbarVerticalCollapse" id="nv-{{ Str::slug($item['title']) }}">
                              <li class="collapsed-nav-item-title d-none">{{ $item['title'] }}</li>
                              @foreach($item['submenu'] as $subItem)
                                <li class="nav-item">
                                  <a class="nav-link" href="{{ route($subItem['route']) }}">
                                    <div class="d-flex align-items-center">
                                      <span class="nav-link-text">{{ $subItem['title'] }}</span>
                                    </div>
                                  </a>
                                </li>
                              @endforeach
                            </ul>
                          </div>
                        </div>
                      @else
                        <!-- single pages without submenu -->
                        <div class="nav-item-wrapper">
                          <a class="nav-link label-1 {{ request()->routeIs($item['route']) ? 'active' : '' }}" href="{{ route($item['route']) }}" role="button" data-bs-toggle="" aria-expanded="false">
                            <div class="d-flex align-items-center">
                              <span class="nav-link-icon">
                                <span data-feather="{{ $item['icon'] }}"></span>
                              </span>
                              <span class="nav-link-text-wrapper">
                                <span class="nav-link-text">{{ $item['title'] }}</span>
                              </span>
                            </div>
                          </a>
                        </div>
                      @endif
                    </li>
                  @endforeach
                @endif
              @endforeach
            </ul>
          </div>
        </div>
        <div class="navbar-vertical-footer"><button class="btn navbar-vertical-toggle border-0 fw-semibold w-100 white-space-nowrap d-flex align-items-center"><span class="uil uil-left-arrow-to-left fs-8"></span><span class="uil uil-arrow-from-right fs-8"></span><span class="navbar-vertical-footer-text ms-2">Collapsed View</span></button></div>
      </nav>
      <nav class="navbar navbar-top fixed-top navbar-expand" id="navbarDefault">
        <div class="collapse navbar-collapse justify-content-between">
          <div class="navbar-logo">
            <button class="btn navbar-toggler navbar-toggler-humburger-icon hover-bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse" aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>
            <a class="navbar-brand me-1 me-sm-3" href="{{ route('dashboard') }}">
              <div class="d-flex align-items-center">
                <div class="d-flex align-items-center">
                  <h5 class="logo-text ms-2 d-none d-sm-block">Tickify</h5>
                </div>
              </div>
            </a>
          </div>
          <ul class="navbar-nav navbar-nav-icons flex-row">
            <li class="nav-item d-lg-none"><a class="nav-link" href="starter.html#" data-bs-toggle="modal" data-bs-target="#searchBoxModal"><span class="d-block" style="height:20px;width:20px;"><span data-feather="search" style="height:19px;width:19px;margin-bottom: 2px;"></span></span></a></li>
            <li class="nav-item dropdown"><a class="nav-link lh-1 pe-0" id="navbarDropdownUser" href="starter.html#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">
                <div class="avatar avatar-l" id="navbar-user-avatar" data-letter-avatar="{{ Auth::check() ? Auth::user()->name : 'Guest User' }}" data-size="48" data-shape="circle">
                </div>
              </a>
              <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-profile shadow border" aria-labelledby="navbarDropdownUser">
                <div class="card position-relative border-0">
                  <div class="card-body p-0">
                    <div class="text-center pt-4 pb-3">
                      <div class="avatar avatar-lg d-flex justify-content-center align-items-center" id="dropdown-user-avatar" data-letter-avatar="{{ Auth::check() ? Auth::user()->name : 'Guest User' }}" data-size="72" data-shape="circle">
                      </div>
                      <h6 class="mt-2 text-body-emphasis">{{ Auth::check() ? Auth::user()->name : 'Guest User' }}</h6>
                    </div>
                    <div class="mb-3 mx-3"><input class="form-control form-control-sm" id="statusUpdateInput" type="text" placeholder="Update your status" /></div>
                  </div>
                  <div class="card-footer p-0 border-top border-translucent">
                    <hr />
                    <div class="px-3"> 
                      <form method="POST" action="{{ route('logout') }}" class="d-inline w-100">
                        @csrf
                        <button type="submit" class="btn btn-phoenix-secondary d-flex flex-center w-100 border-0"> 
                          <span class="me-2" data-feather="log-out"></span>Sign out
                        </button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const avatarElements = document.querySelectorAll('[data-letter-avatar]');
    
    avatarElements.forEach(function(element) {
        const name = element.getAttribute('data-letter-avatar');
        const size = element.getAttribute('data-size') || '48';
        const shape = element.getAttribute('data-shape') || 'circle';
        
        if (name && name !== '') {
            const letterAvatar = new LetterAvatar(name);
            const avatarData = letterAvatar.getAvatarWithColor();
            
            element.innerHTML = '';
            
            const avatarDiv = document.createElement('div');
            avatarDiv.style.width = size + 'px';
            avatarDiv.style.height = size + 'px';
            avatarDiv.style.backgroundColor = avatarData.backgroundColor;
            avatarDiv.style.borderRadius = shape === 'circle' ? '50%' : '8px';
            avatarDiv.style.display = 'flex';
            avatarDiv.style.alignItems = 'center';
            avatarDiv.style.justifyContent = 'center';
            avatarDiv.style.color = '#ffffff';
            avatarDiv.style.fontWeight = 'bold';
            avatarDiv.style.fontSize = (parseInt(size) * 0.4) + 'px';
            avatarDiv.style.fontFamily = 'inherit';
            avatarDiv.textContent = avatarData.initials;
            
            element.appendChild(avatarDiv);
        }
    });
});
</script>