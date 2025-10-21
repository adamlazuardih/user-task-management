class UserManager {
    constructor() {
        this.table = null;
        this.initDataTable();
        this.bindEvents();
    }

    initDataTable() {
        this.table = $('#usersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '/api/admin/users',
                type: 'GET'
            },
            columns: [
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                {
                    data: 'role',
                    name: 'role',
                    render: function (data) {
                        const roleClass = data === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800';
                        return `<span class="px-2 py-1 rounded-full text-xs ${roleClass}">${data.toUpperCase()}</span>`;
                    }
                },
                {
                    data: 'tasks_count',
                    name: 'tasks_count',
                    render: function (data) {
                        return data || '0';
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
            order: [[4, 'desc']]
        });
    }

    renderActions(id, row) {
        return `
            <button class="edit-user text-indigo-600 hover:text-indigo-900 mr-3" data-id="${id}">
                <i class="fas fa-edit"></i>
            </button>
            <button class="delete-user text-red-600 hover:text-red-900" data-id="${id}">
                <i class="fas fa-trash"></i>
            </button>
        `;
    }

    bindEvents() {
        $('#addUserBtn').on('click', () => this.showModal());
        $('#closeUserModal, #cancelUserBtn').on('click', () => this.hideModal());
        $('#userForm').on('submit', (e) => this.handleSubmit(e));

        $('#usersTable').on('click', '.edit-user', (e) => {
            const userId = $(e.currentTarget).data('id');
            this.editUser(userId);
        });

        $('#usersTable').on('click', '.delete-user', (e) => {
            const userId = $(e.currentTarget).data('id');
            this.deleteUser(userId);
        });
    }

    showModal(user = null) {
        const modal = $('#userModal');

        if (user) {
            $('#userModalTitle').text('Edit User');
            $('#userId').val(user.id);
            $('#userName').val(user.name);
            $('#userEmail').val(user.email);
            $('#userRole').val(user.role);
            $('#password').attr('required', false);
            $('#password_confirmation').attr('required', false);
        } else {
            $('#userModalTitle').text('Add New User');
            $('#userForm')[0].reset();
            $('#userId').val('');
            $('#password').attr('required', true);
            $('#password_confirmation').attr('required', true);
        }

        this.clearErrors();
        modal.removeClass('hidden');
    }

    hideModal() {
        $('#userModal').addClass('hidden');
        this.clearErrors();
    }

    clearErrors() {
        $('.user-error').addClass('hidden').text('');
        $('input, select').removeClass('border-red-500');
    }

    showErrors(errors) {
        this.clearErrors();
        for (const field in errors) {
            $(`#user${field.charAt(0).toUpperCase() + field.slice(1)}`).addClass('border-red-500');
            $(`#${field}UserError`).removeClass('hidden').text(errors[field][0]);
        }
    }

    async handleSubmit(e) {
        e.preventDefault();

        const formData = new FormData(e.target);
        const userId = $('#userId').val();
        const url = userId ? `/api/admin/users/${userId}` : '/api/admin/users';
        const method = userId ? 'PUT' : 'POST';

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

    async editUser(userId) {
        try {
            const response = await $.ajax({
                url: `/api/admin/users`,
                type: 'GET'
            });

            const user = response.data.find(u => u.id == userId);
            if (user) {
                this.showModal(user);
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load user details'
            });
        }
    }

    async deleteUser(userId) {
        const result = await Swal.fire({
            title: 'Are you sure?',
            text: "This will permanently delete the user and all their tasks!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        });

        if (result.isConfirmed) {
            try {
                const response = await $.ajax({
                    url: `/api/admin/users/${userId}`,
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
                    text: error.responseJSON?.message || 'Failed to delete user'
                });
            }
        }
    }
}

$(document).ready(function () {
    window.userManager = new UserManager();
});
