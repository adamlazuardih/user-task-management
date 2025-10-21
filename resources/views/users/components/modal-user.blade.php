<div id="userModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-sm mx-auto">
            <div class="flex items-center justify-between p-4 border-b">
                <h3 id="userModalTitle" class="text-base font-semibold">Add New User</h3>
                <button id="closeUserModal" class="text-gray-400 hover:text-gray-600 text-sm">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="userForm" class="p-4 space-y-3">
                @csrf
                <input type="hidden" id="userId" name="id">

                <div>
                    <label for="userName" class="block text-xs font-medium text-gray-700 mb-1">Name *</label>
                    <input type="text" id="userName" name="name" required
                        class="text-sm block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1 px-2">
                    <div class="text-red-500 text-xs hidden mt-1 user-error" id="nameUserError"></div>
                </div>

                <div>
                    <label for="userEmail" class="block text-xs font-medium text-gray-700 mb-1">Email *</label>
                    <input type="email" id="userEmail" name="email" required
                        class="text-sm block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1 px-2">
                    <div class="text-red-500 text-xs hidden mt-1 user-error" id="emailUserError"></div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-gray-700 mb-1" id="passwordLabel">Password *</label>
                    <input type="password" id="password" name="password" required
                        class="password-field text-sm block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1 px-2">
                    <div class="text-red-500 text-xs hidden mt-1 user-error" id="passwordUserError"></div>
                    <div class="text-xs text-gray-500 mt-1 hidden" id="passwordHint">Leave blank to keep current password</div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-medium text-gray-700 mb-1" id="passwordConfirmationLabel">Confirm Password *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="password-field text-sm block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1 px-2">
                    <div class="text-red-500 text-xs hidden mt-1 user-error" id="password_confirmationUserError"></div>
                </div>

                <div>
                    <label for="userRole" class="block text-xs font-medium text-gray-700 mb-1">Role *</label>
                    <select id="userRole" name="role" required
                        class="text-sm block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1 px-2">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                    <div class="text-red-500 text-xs hidden mt-1 user-error" id="roleUserError"></div>
                </div>

                <div class="flex justify-end space-x-2 pt-3">
                    <button type="button" id="cancelUserBtn"
                        class="text-xs px-3 py-1.5 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md">
                        Cancel
                    </button>
                    <button type="submit"
                        class="text-xs px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-black rounded-md">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
