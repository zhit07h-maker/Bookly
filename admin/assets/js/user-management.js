/**
 * User Management Module
 * Handles all user-related CRUD operations
 */

class UserManager {
    constructor() {
        this.users = JSON.parse(localStorage.getItem('users')) || [];
        this.editUserIndex = null;
        this.userForm = null;
        this.userTableBody = null;
        this.init();
    }

    init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setupElements());
        } else {
            this.setupElements();
        }
    }

    setupElements() {
        this.userForm = document.getElementById('userForm');
        this.userTableBody = document.getElementById('userTableBody');
        
        if (this.userForm) {
            this.setupEventListeners();
            this.renderUsers();
        }
    }

    setupEventListeners() {
        this.userForm.addEventListener('submit', (e) => this.handleUserSubmit(e));
    }

    handleUserSubmit(e) {
        e.preventDefault();

        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value.trim();
        const role = document.getElementById('userRole').value;

        // Basic validation
        if (!username || !password || !role) {
            this.showAlert('Please fill in all fields', 'warning');
            return;
        }

        // Check for duplicate username (only when adding new user)
        if (this.editUserIndex === null && this.users.some(user => user.username === username)) {
            this.showAlert('Username already exists', 'danger');
            return;
        }

        const userData = { username, password, role };

        if (this.editUserIndex === null) {
            // Add new user
            this.users.push(userData);
            this.showAlert('User added successfully', 'success');
        } else {
            // Update existing user
            this.users[this.editUserIndex] = userData;
            this.editUserIndex = null;
            this.showAlert('User updated successfully', 'success');
        }

        this.saveUsers();
        this.userForm.reset();
        this.renderUsers();
    }

    renderUsers() {
        if (!this.userTableBody) return;

        this.userTableBody.innerHTML = '';
        
        if (this.users.length === 0) {
            this.userTableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-muted">No users found</td>
                </tr>
            `;
            return;
        }

        this.users.forEach((user, index) => {
            const row = document.createElement('tr');
            const userRole = user.role || 'user'; // Default to 'user' for backward compatibility
            const roleClass = this.getRoleClass(userRole);

            row.innerHTML = `
                <td>${index + 1}</td>
                <td>${this.escapeHtml(user.username)}</td>
                <td>${this.maskPassword(user.password)}</td>
                <td>
                    <span class="badge ${roleClass}">${this.capitalizeFirst(userRole)}</span>
                </td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="userManager.editUser(${index})" title="Edit User">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="userManager.deleteUser(${index})" title="Delete User">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </td>
            `;
            this.userTableBody.appendChild(row);
        });
    }

    editUser(index) {
        if (index < 0 || index >= this.users.length) return;

        const user = this.users[index];
        document.getElementById('username').value = user.username;
        document.getElementById('password').value = user.password;
        document.getElementById('userRole').value = user.role || 'user';
        this.editUserIndex = index;

        // Update form button text
        const submitBtn = this.userForm.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Update User';
            submitBtn.classList.remove('btn-primary');
            submitBtn.classList.add('btn-warning');
        }

        // Scroll to form
        this.userForm.scrollIntoView({ behavior: 'smooth' });
    }

    deleteUser(index) {
        if (index < 0 || index >= this.users.length) return;

        const user = this.users[index];
        if (confirm(`Are you sure you want to delete user "${user.username}"?`)) {
            this.users.splice(index, 1);
            this.saveUsers();
            this.renderUsers();
            this.showAlert('User deleted successfully', 'success');
        }
    }

    saveUsers() {
        localStorage.setItem('users', JSON.stringify(this.users));
    }

    maskPassword(password) {
        return '*'.repeat(password.length);
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    getRoleClass(role) {
        const roleClasses = {
            'admin': 'bg-danger',
            'manager': 'bg-warning text-dark',
            'staff': 'bg-info',
            'user': 'bg-secondary'
        };
        return roleClasses[role] || 'bg-secondary';
    }

    capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    showAlert(message, type = 'info') {
        // Create alert element
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Insert at the top of the user section
        const userSection = document.getElementById('user-section');
        if (userSection) {
            userSection.insertBefore(alertDiv, userSection.firstChild);
            
            // Auto-remove after 3 seconds
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 3000);
        }
    }

    resetForm() {
        if (this.userForm) {
            this.userForm.reset();
            // Reset role to default
            document.getElementById('userRole').value = 'user';
            this.editUserIndex = null;

            // Reset button text
            const submitBtn = this.userForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="bi bi-plus-circle"></i> Add User';
                submitBtn.classList.remove('btn-warning');
                submitBtn.classList.add('btn-primary');
            }
        }
    }

    getUsers() {
        return [...this.users]; // Return copy to prevent external modification
    }

    getUserCount() {
        return this.users.length;
    }
}

// Global functions for backward compatibility
function editUser(index) {
    if (window.userManager) {
        window.userManager.editUser(index);
    }
}

function deleteUser(index) {
    if (window.userManager) {
        window.userManager.deleteUser(index);
    }
}
