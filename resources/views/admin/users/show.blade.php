<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('User Details: :name', ['name' => $user->name]) }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('admin.users.edit', $user) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
                <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to Users
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">User Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <strong>Full Name:</strong> {{ $user->name }}
                                </div>
                                <div>
                                    <strong>Email Address:</strong> {{ $user->email }}
                                </div>
                                <div>
                                    <strong>Role:</strong>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' : 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                                <div>
                                    <strong>Email Verified:</strong>
                                    @if($user->email_verified_at)
                                        <span class="text-green-600 dark:text-green-400">✓ Verified</span>
                                    @else
                                        <span class="text-red-600 dark:text-red-400">✗ Not Verified</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold mb-4">Account Details</h3>
                            <div class="space-y-3">
                                <div>
                                    <strong>Created At:</strong> {{ $user->created_at->format('d M Y H:i') }}
                                </div>
                                <div>
                                    <strong>Last Updated:</strong> {{ $user->updated_at->format('d M Y H:i') }}
                                </div>
                                <div>
                                    <strong>User ID:</strong> {{ $user->id }}
                                </div>
                                @if($user->id === auth()->id())
                                    <div class="bg-blue-50 dark:bg-blue-900/20 p-3 rounded-lg">
                                        <strong class="text-blue-800 dark:text-blue-200">Note:</strong>
                                        <span class="text-blue-700 dark:text-blue-300">This is your own account</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity Section (if needed in future) -->
                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-semibold mb-4">Recent Activity</h3>
                        <div class="text-gray-500 dark:text-gray-400 italic">
                            Activity tracking can be implemented here in the future.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
