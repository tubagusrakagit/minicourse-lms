<aside class="w-64 bg-blue-800 text-white flex flex-col flex-shrink-0 transition-all duration-300 h-screen fixed md:relative z-30"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">
    
    <div class="h-16 flex items-center justify-center border-b border-blue-700 bg-blue-900">
        <h1 class="text-xl font-bold tracking-wider uppercase">MiniCourse</h1>
    </div>

    <nav class="flex-1 overflow-y-auto py-4">
        <ul class="space-y-1 px-2">

            <li>
                @php
                    // Cek link aktif (support admin dashboard & student dashboard)
                    $dashboardActive = request()->routeIs('dashboard') || request()->routeIs('admin.dashboard');
                    $dashboardLink = Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard');
                @endphp
                
                <a href="{{ $dashboardLink }}" 
                   class="flex items-center px-4 py-3 rounded-lg transition-colors group
                   {{ $dashboardActive ? 'bg-blue-700 text-white shadow-md' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                    
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>

            @if(Auth::user()->role === 'admin')
                
                <li class="px-4 mt-6 mb-2 text-xs font-semibold text-blue-300 uppercase tracking-wider">
                    Administrator
                </li>

                <li>
                    <a href="{{ route('admin.users.index') }}" 
                       class="flex items-center px-4 py-3 rounded-lg transition-colors group
                       {{ request()->routeIs('admin.users.*') ? 'bg-blue-700 text-white shadow-md' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                        
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span class="font-medium">Manage Users</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.courses.index') }}" 
                       class="flex items-center px-4 py-3 rounded-lg transition-colors group
                       {{ request()->routeIs('admin.courses.*') ? 'bg-blue-700 text-white shadow-md' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                        
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        <span class="font-medium">Manage Courses</span>
                    </a>
                </li>

            @else
                <li class="px-4 mt-6 mb-2 text-xs font-semibold text-blue-300 uppercase tracking-wider">
                    Siswa
                </li>
                <li>
                    <a href="#" class="flex items-center px-4 py-3 rounded-lg text-blue-100 hover:bg-blue-700 hover:text-white transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <span class="font-medium">Katalog Kelas</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-4 py-3 rounded-lg text-blue-100 hover:bg-blue-700 hover:text-white transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        <span class="font-medium">Kelas Saya</span>
                    </a>
                </li>
            @endif

        </ul>
    </nav>

    <div class="p-4 border-t border-blue-700">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center w-full px-4 py-2 text-blue-100 hover:bg-red-600 hover:text-white rounded-lg transition-colors">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span class="font-medium">Logout</span>
            </button>
        </form>
    </div>
</aside>