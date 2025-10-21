<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Management') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div
                        class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 space-y-4 md:space-y-0">
                        <div>
                            <h3 class="text-lg font-semibold">User Management</h3>
                        </div>
                        <button id="addUserBtn"
                            class="bg-indigo-600 hover:bg-indigo-700 text-black px-4 py-2 rounded-md flex items-center space-x-2">
                            <i class="fas fa-plus"></i>
                            <span>Add User</span>
                        </button>
                    </div>

                    <div class="mt-6">
                        <table id="usersTable" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Tasks Count</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('users.components.modal-user')
</x-app-layout>

@push('scripts')
    <script src="{{ asset('js/users.js') }}"></script>
@endpush
