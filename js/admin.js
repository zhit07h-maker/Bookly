// Helper functions for localStorage
const getUsers = () => JSON.parse(localStorage.getItem('users') || '[]');
const saveUsers = u => localStorage.setItem('users', JSON.stringify(u));

// Render users in table
const userTable = document.getElementById('userTable');
function renderUsers() {
  userTable.innerHTML = '';
  getUsers().forEach((u, i) => {
    userTable.innerHTML += `
      <tr>
        <td>${u.username}</td>
        <td>
          <button class="btn btn-sm btn-primary me-2" onclick="editUser(${i})">Edit</button>
          <button class="btn btn-sm btn-danger" onclick="deleteUser(${i})">Delete</button>
        </td>
      </tr>`;
  });
}

// Handle form submission
const userForm = document.getElementById('userForm');
userForm.addEventListener('submit', e => {
  e.preventDefault();
  const idx = document.getElementById('userIdx').value;
  const username = document.getElementById('username').value;
  const password = document.getElementById('password').value;
  
  const users = getUsers();
  if (idx === '') {
    users.push({ username, password });  
  } else {
    users[idx] = { username, password };
  }
  saveUsers(users);
  renderUsers();
  
  userForm.reset();
  document.getElementById('userIdx').value = '';
  bootstrap.Modal.getInstance(document.getElementById('userModal')).hide();
});

// Edit and Delete functions
window.editUser = i => {
  const u = getUsers()[i];
  document.getElementById('userIdx').value = i;
  document.getElementById('username').value = u.username;
  document.getElementById('password').value = u.password;
  new bootstrap.Modal(document.getElementById('userModal')).show();
};

window.deleteUser = i => {
  const users = getUsers();
  users.splice(i, 1);
  saveUsers(users);
  renderUsers();
};

// Initial render
renderUsers();
