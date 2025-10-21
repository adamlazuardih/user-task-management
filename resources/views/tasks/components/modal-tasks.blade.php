<div id="taskModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-sm mx-auto">
            <div class="flex items-center justify-between p-4 border-b">
                <h3 id="modalTitle" class="text-base font-semibold">Add New Task</h3>
                <button id="closeModal" class="text-gray-400 hover:text-gray-600 text-sm">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="taskForm" class="p-4 space-y-3">
                @csrf
                <input type="hidden" id="taskId" name="id">

                <div>
                    <label for="title" class="block text-xs font-medium text-gray-700 mb-1">Title *</label>
                    <input type="text" id="title" name="title" required
                        class="text-sm block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1 px-2">
                    <div class="text-red-500 text-xs hidden mt-1" id="titleError"></div>
                </div>

                <div>
                    <label for="description" class="block text-xs font-medium text-gray-700 mb-1">Description</label>
                    <textarea id="description" name="description" rows="2"
                        class="text-sm block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1 px-2"></textarea>
                    <div class="text-red-500 text-xs hidden mt-1" id="descriptionError"></div>
                </div>

                <div>
                    <label for="status" class="block text-xs font-medium text-gray-700 mb-1">Status *</label>
                    <select id="status" name="status" required
                        class="text-sm block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1 px-2">
                        <option value="to-do">To Do</option>
                        <option value="in-progress">In Progress</option>
                        <option value="done">Done</option>
                    </select>
                    <div class="text-red-500 text-xs hidden mt-1" id="statusError"></div>
                </div>

                <div class="flex justify-end space-x-2 pt-3">
                    <button type="button" id="cancelBtn"
                        class="text-xs px-3 py-1.5 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md">
                        Cancel
                    </button>
                    <button type="submit"
                        class="text-xs px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-gray rounded-md">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
