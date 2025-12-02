<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('User Management') }}
            </h2>
            <a href="{{ route('admin.users.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Add New User
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-amber-200">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto">
                            <thead class="bg-amber-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-amber-800 font-semibold">Name</th>
                                    <th class="px-4 py-2 text-left text-amber-800 font-semibold">Email</th>
                                    <th class="px-4 py-2 text-left text-amber-800 font-semibold">Role</th>
                                    <th class="px-4 py-2 text-left text-amber-800 font-semibold">Created At</th>
                                    <th class="px-4 py-2 text-left text-amber-800 font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-amber-100">
                                @forelse($users as $user)
                                    <tr class="hover:bg-amber-25 transition-colors">
                                        <td class="px-4 py-2">{{ $user->name }}</td>
                                        <td class="px-4 py-2">{{ $user->email }}</td>
                                        <td class="px-4 py-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                {{ $user->role === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-orange-100 text-orange-800' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2">{{ $user->created_at->format('d M Y') }}</td>
                                        <td class="px-4 py-2 space-x-2">
                                            <a href="{{ route('admin.users.show', $user) }}" class="text-amber-600 hover:text-amber-700 font-medium">View</a>
                                            <a href="{{ route('admin.users.edit', $user) }}" class="text-amber-600 hover:text-amber-700 font-medium">Edit</a>
                                            @if($user->id !== auth()->id())
                                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-700 font-medium" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                                </form>
                                            @else
                                                <span class="text-amber-400 text-sm">(Current User)</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-2 text-center text-amber-600">No users found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
