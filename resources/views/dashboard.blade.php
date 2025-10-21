<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-2xl font-bold mb-4">Dashboard</h1>

                    <!-- User Info Card -->
                    <div class="bg-blue-50 p-6 rounded-lg mb-6">
                        <h2 class="text-lg font-semibold mb-2">User Information</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600">Name:</p>
                                <p class="font-medium">{{ Auth::user()->name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Email:</p>
                                <p class="font-medium">{{ Auth::user()->email }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Role:</p>
                                <p class="font-medium">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                        {{ Auth::user()->role }}
                                    </span>
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-600">Login Time:</p>
                                <p class="font-medium">{{ now()->format('Y-m-d H:i:s') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Role-based Content -->
                    @if(Auth::user()->isAdmin())
                    <div class="bg-green-50 p-6 rounded-lg mb-6">
                        <h2 class="text-lg font-semibold mb-4">Admin Privileges</h2>
                        <p class="text-green-700">You have administrator access. You can manage users and all tasks.</p>
                        <div class="mt-4 space-x-4">
                            <a href="" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md">
                                Go to Tasks Management
                            </a>
                            <a href="" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-md">
                                Go to Users Management
                            </a>
                        </div>
                    </div>
                    @else
                    <div class="bg-yellow-50 p-6 rounded-lg mb-6">
                        <h2 class="text-lg font-semibold mb-4">User Access</h2>
                        <p class="text-yellow-700">You have regular user access. You can manage your own tasks.</p>
                        <div class="mt-4">
                            <a href="" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md">
                                Go to My Tasks
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="mt-8">
                        <h2 class="text-lg font-semibold mb-4">Quick Actions</h2>
                        <div class="flex space-x-4">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                                    Logout
                                </button>
                            </form>
                            <a href="" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                                Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
