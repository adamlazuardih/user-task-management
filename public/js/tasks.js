class TaskManager {
    constructor() {
        this.table = null;
        this.currentUser = window.currentUser || {};
        this.initDataTable();
        this.bindEvents();
        this.loadUsers();
    }

    initDataTable() {
        this.table = $('#tasksTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '/api/tasks',
                type: 'GET',
                data: function (d) {
                    d.status = $('#statusFilter').val();
                }
            },
            columns: [
                { data: 'title', name: 'title' },
                {
                    data: 'description',
                    name: 'description',
                    render: function (data) {
                        return data || 'No description';
                    }
                },
                {
                    data: 'status',
                    name: 'status',
                    render: function (data) {
                        const statusClass = {
                            'to-do': 'badge-status-todo',
                            'in-progress': 'badge-status-in-progress',
                            'done': 'badge-status-done'
                        }[data] || 'badge-status-todo';

                        const statusText = data.replace('-', ' ').toUpperCase();
                        return `<span class="badge ${statusClass} px-2 py-1 rounded-full text-xs">${statusText}</span>`;
                    }
                },
                {
                    data: 'user.name',
                    name: 'user.name',
                    render: function (data) {
                        return data || 'N/A';
                    }
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    render: function (data) {
                        return new Date(data).toLocaleDateString();
                    }
                },
                {
                    data: 'id',
                    name: 'actions',
                    orderable: false,
                    searchable: false,
                    render: (data, type, row) => this.renderActions(data, row)
                }
            ],
            order: [[4, 'desc']],
            language: {
                emptyTable: "No tasks found",
                zeroRecords: "No matching tasks found"
            }
        });
    }

    renderActions(id, row) {
        return `
            <button class="edit-task text-indigo-600 hover:text-indigo-900 mr-3" data-id="${id}">
                <i class="fas fa-edit"></i>
            </button>
            <button class="delete-task text-red-600 hover:text-red-900" data-id="${id}">
                <i class="fas fa-trash"></i>
            </button>
        `;
    }


    bindEvents() {
        $('#addTaskBtn').on('click', () => this.showModal());
        $('#closeModal, #cancelBtn').on('click', () => this.hideModal());
        $('#statusFilter').on('change', () => this.table.ajax.reload());
        $('#taskForm').on('submit', (e) => this.handleSubmit(e));
        $('#tasksTable').on('click', '.edit-task', (e) => {
            const taskId = $(e.currentTarget).data('id');
            this.editTask(taskId);
        });

        $('#tasksTable').on('click', '.delete-task', (e) => {
            const taskId = $(e.currentTarget).data('id');
            this.deleteTask(taskId);
        });
    }

    showModal(task = null) {
        const modal = $('#taskModal');
        const form = $('#taskForm');

        if (task) {
            $('#modalTitle').text('Edit Task');
            $('#taskId').val(task.id);
            $('#title').val(task.title);
            $('#description').val(task.description);
            $('#status').val(task.status);
            if (this.currentUser.is_admin) {
                $('#user_id').val(task.user_id);
            }
        } else {
            $('#modalTitle').text('Add New Task');
            form[0].reset();
            $('#taskId').val('');
            if (this.currentUser.is_admin) {
                $('#user_id').val('');
            }
        }

        this.clearErrors();
        modal.removeClass('hidden');
    }

    hideModal() {
        $('#taskModal').addClass('hidden');
        this.clearErrors();
    }

    clearErrors() {
        $('.text-red-500').addClass('hidden').text('');
        $('input, select, textarea').removeClass('border-red-500');
    }

    showErrors(errors) {
        this.clearErrors();
        for (const field in errors) {
            $(`#${field}`).addClass('border-red-500');
            $(`#${field}Error`).removeClass('hidden').text(errors[field][0]);
        }
    }

    async loadUsers() {
        if (!this.currentUser.is_admin) return;

        try {
            const response = await $.ajax({
                url: '/api/admin/users',
                type: 'GET'
            });

            const userSelect = $('#user_id');
            userSelect.empty().append('<option value="">Select User</option>');

            response.data.forEach(user => {
                userSelect.append(`<option value="${user.id}">${user.name} (${user.email})</option>`);
            });
        } catch (error) {
            console.error('Failed to load users:', error);
        }
    }

    async handleSubmit(e) {
        e.preventDefault();

        const formData = new FormData(e.target);
        const taskId = $('#taskId').val();
        const url = taskId ? `/api/tasks/${taskId}` : '/api/tasks';
        const method = taskId ? 'PUT' : 'POST';
        if (!this.currentUser.is_admin) {
            formData.set('user_id', this.currentUser.id);
        }

        try {
            const response = await $.ajax({
                url: url,
                method: method,
                data: Object.fromEntries(formData),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                }
            });

            this.hideModal();
            this.table.ajax.reload();

            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: response.message,
                timer: 2000,
                showConfirmButton: false
            });
        } catch (error) {
            if (error.status === 422) {
                this.showErrors(error.responseJSON.errors);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: error.responseJSON?.message || 'Something went wrong!'
                });
            }
        }
    }

    async editTask(taskId) {
        try {
            const response = await $.ajax({
                url: `/api/tasks`,
                type: 'GET',
                data: { specific_task: taskId }
            });

            const task = response.data.find(t => t.id == taskId);
            if (task) {
                this.showModal(task);
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load task details'
            });
        }
    }

    async deleteTask(taskId) {
        const result = await Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        });

        if (result.isConfirmed) {
            try {
                const response = await $.ajax({
                    url: `/api/tasks/${taskId}`,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                this.table.ajax.reload();

                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: error.responseJSON?.message || 'Failed to delete task'
                });
            }
        }
    }
}

$(document).ready(function () {
    window.taskManager = new TaskManager();
});
