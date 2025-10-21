<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Task Management') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Header dengan Filter dan Add Button -->
                    <div
                        class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 space-y-4 md:space-y-0">
                        <div>
                            <h3 class="text-lg font-semibold">All Tasks</h3>
                        </div>
                        <div class="flex space-x-3">
                            <!-- Filter Status -->
                            <select id="statusFilter"
                                class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Status</option>
                                <option value="to-do">To Do</option>
                                <option value="in-progress">In Progress</option>
                                <option value="done">Done</option>
                            </select>

                            <!-- Add Task Button -->
                            <button id="addTaskBtn"
                                class="bg-indigo-600 hover:bg-indigo-700 text-gray px-4 py-2 rounded-md flex items-center space-x-2">
                                <i class="fas fa-plus"></i>
                                <span>Add Task</span>
                            </button>
                        </div>
                    </div>

                    <!-- Tasks Table -->
                    <div class="mt-6">
                        <table id="tasksTable" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Assigned To</th>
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

    @include('tasks.components.modal-tasks')
</x-app-layout>

@push('scripts')
    <script src="{{ asset('js/tasks.js') }}"></script>
@endpush
