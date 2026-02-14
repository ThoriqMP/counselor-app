<x-admin-layout>
    <x-slot name="header">
        User Management
    </x-slot>

    <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg p-4 sm:p-6 mb-6 border border-gray-100 dark:border-slate-700">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-3">
            <div class="flex gap-2">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search users..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-all text-sm">
                </div>
                
                <a href="{{ route('admin.users.create') }}" class="flex items-center justify-center p-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-500/20 transition-all duration-300 transform hover:scale-105">
                    <i data-lucide="plus" class="w-5 h-5"></i>
                    <span class="hidden sm:inline ml-2 font-medium">Add User</span>
                </a>
            </div>

            <div class="flex gap-2">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="filter" class="w-4 h-4 text-gray-400"></i>
                    </div>
                    <select name="role" class="w-full pl-10 pr-8 py-2.5 rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm text-sm appearance-none">
                        <option value="">All Roles</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="psychologist" {{ request('role') == 'psychologist' ? 'selected' : '' }}>Psychologist</option>
                        <option value="counselor" {{ request('role') == 'counselor' ? 'selected' : '' }}>Counselor</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400"></i>
                    </div>
                </div>

                <button type="submit" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 dark:bg-slate-700 dark:hover:bg-slate-600 text-white font-medium rounded-xl shadow-md transition-colors text-sm whitespace-nowrap">
                    Apply Filter
                </button>
            </div>
        </form>
    </div>

    @if (session('success'))
        <div class="bg-green-100/80 dark:bg-green-900/30 backdrop-blur-sm border border-green-400 dark:border-green-600 text-green-700 dark:text-green-400 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100/80 dark:bg-red-900/30 backdrop-blur-sm border border-red-400 dark:border-red-600 text-red-700 dark:text-red-400 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                        @foreach ($users as $user)
                            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-4 sm:p-6 flex flex-col items-center hover:shadow-lg transition-all duration-300 relative group">
                                <div class="absolute top-4 right-4">
                                    <span class="flex h-3 w-3">
                                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $user->is_active ? 'bg-green-400 opacity-75' : 'bg-gray-400 opacity-0' }}"></span>
                                      <span class="relative inline-flex rounded-full h-3 w-3 {{ $user->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                    </span>
                                </div>

                                <div class="w-20 h-20 rounded-full flex items-center justify-center text-2xl font-bold mb-4 shadow-inner
                                    {{ $user->role === 'admin' ? 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400' : '' }}
                                    {{ $user->role === 'psychologist' ? 'bg-purple-100 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400' : '' }}
                                    {{ $user->role === 'counselor' ? 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400' : '' }}
                                    {{ $user->role === 'user' ? 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400' : '' }}">
                                    {{ substr($user->name, 0, 1) }}
                                </div>

                                <h3 class="text-lg font-bold text-gray-900 dark:text-white text-center truncate w-full px-2">{{ $user->name }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 text-center truncate w-full px-2">{{ $user->email }}</p>

                                <span class="px-4 py-1.5 text-xs font-bold uppercase tracking-wider rounded-full mb-6 shadow-sm
                                    {{ $user->role === 'admin' ? 'bg-red-50 text-red-700 border border-red-200 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800' : '' }}
                                    {{ $user->role === 'psychologist' ? 'bg-purple-50 text-purple-700 border border-purple-200 dark:bg-purple-900/20 dark:text-purple-300 dark:border-purple-800' : '' }}
                                    {{ $user->role === 'counselor' ? 'bg-green-50 text-green-700 border border-green-200 dark:bg-green-900/20 dark:text-green-300 dark:border-green-800' : '' }}
                                    {{ $user->role === 'user' ? 'bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-900/20 dark:text-blue-300 dark:border-blue-800' : '' }}">
                                    {{ ucfirst($user->role) }}
                                </span>

                                <div class="mt-auto w-full pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center px-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 text-sm font-medium flex items-center p-2 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 rounded-lg transition-colors">
                                        <i data-lucide="edit-2" class="w-4 h-4 mr-1"></i> Edit
                                    </a>
                                    
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-sm font-medium flex items-center p-2 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                                                <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i> Delete
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-xs italic">Current User</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $users->withQueryString()->links() }}
                    </div>
</x-admin-layout>
