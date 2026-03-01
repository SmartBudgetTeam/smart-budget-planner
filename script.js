// ===================================
// GLOBAL VARIABLES
// ===================================

let currentUser = null;
let dashboardData = {
    income: 0,
    expenses: 0,
    budget: 0,
    savings: 0
};

// ===================================
// PAGE INITIALIZATION
// ===================================

// Check if user is logged in when page loads
window.addEventListener('DOMContentLoaded', function() {
    checkLoginStatus();
});

// Function to check login status
async function checkLoginStatus() {
    try {
        const response = await fetch('backend/get_dashboard_data.php');
        const data = await response.json();

        if (!data.success) {
            // User not logged in, redirect to login page
            window.location.href = 'index.html';
            return;
        }

        // User is logged in
        currentUser = data.data.username;
        document.getElementById('welcomeUser').textContent = `Welcome, ${currentUser}`;
        
        // Load dashboard data
        loadDashboardData();
        loadExpenses();
        displayCurrentMonth();
        
        // Set today's date as default in expense form
        document.getElementById('expense_date').valueAsDate = new Date();

    } catch (error) {
        console.error('Error checking login status:', error);
        window.location.href = 'index.html';
    }
}

// ===================================
// DASHBOARD DATA FUNCTIONS
// ===================================

// Function to load dashboard summary data
async function loadDashboardData() {
    try {
        const response = await fetch('backend/get_dashboard_data.php');
        const data = await response.json();

        if (data.success) {
            dashboardData = data.data;
            updateDashboardUI();
        }
    } catch (error) {
        console.error('Error loading dashboard data:', error);
    }
}

// Function to update dashboard UI with data
function updateDashboardUI() {
    document.getElementById('totalIncome').textContent = `₹${dashboardData.income.toFixed(2)}`;
    document.getElementById('totalExpenses').textContent = `₹${dashboardData.expenses.toFixed(2)}`;
    document.getElementById('budgetLimit').textContent = `₹${dashboardData.budget.toFixed(2)}`;
    document.getElementById('totalSavings').textContent = `₹${dashboardData.savings.toFixed(2)}`;
}

// Function to display current month
function displayCurrentMonth() {
    const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                    'July', 'August', 'September', 'October', 'November', 'December'];
    const now = new Date();
    const monthYear = `${months[now.getMonth()]} ${now.getFullYear()}`;
    document.getElementById('currentMonth').textContent = monthYear;
}

// ===================================
// INCOME MODAL FUNCTIONS
// ===================================

// Show income modal
function showIncomeModal() {
    document.getElementById('incomeModal').style.display = 'block';
    // Pre-fill with current income if exists
    if (dashboardData.income > 0) {
        document.getElementById('income_amount').value = dashboardData.income;
    }
}

// Close income modal
function closeIncomeModal() {
    document.getElementById('incomeModal').style.display = 'none';
    document.getElementById('incomeForm').reset();
    clearModalMessage('incomeMessage');
}

// Handle income form submission
document.getElementById('incomeForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch('backend/add_income.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if (data.success) {
            showModalMessage('incomeMessage', data.message, 'success');
            setTimeout(() => {
                closeIncomeModal();
                loadDashboardData();
            }, 1500);
        } else {
            showModalMessage('incomeMessage', data.message, 'error');
        }
    } catch (error) {
        showModalMessage('incomeMessage', 'An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
});

// ===================================
// BUDGET MODAL FUNCTIONS
// ===================================

// Show budget modal
function showBudgetModal() {
    document.getElementById('budgetModal').style.display = 'block';
    // Pre-fill with current budget if exists
    if (dashboardData.budget > 0) {
        document.getElementById('budget_amount').value = dashboardData.budget;
    }
}

// Close budget modal
function closeBudgetModal() {
    document.getElementById('budgetModal').style.display = 'none';
    document.getElementById('budgetForm').reset();
    clearModalMessage('budgetMessage');
}

// Handle budget form submission
document.getElementById('budgetForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch('backend/set_budget.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if (data.success) {
            showModalMessage('budgetMessage', data.message, 'success');
            setTimeout(() => {
                closeBudgetModal();
                loadDashboardData();
            }, 1500);
        } else {
            showModalMessage('budgetMessage', data.message, 'error');
        }
    } catch (error) {
        showModalMessage('budgetMessage', 'An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
});

// ===================================
// EXPENSE MODAL FUNCTIONS
// ===================================

// Show expense modal
function showExpenseModal() {
    document.getElementById('expenseModal').style.display = 'block';
    document.getElementById('expense_date').valueAsDate = new Date();
}

// Close expense modal
function closeExpenseModal() {
    document.getElementById('expenseModal').style.display = 'none';
    document.getElementById('expenseForm').reset();
    clearModalMessage('expenseMessage');
}

// Handle expense form submission
document.getElementById('expenseForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch('backend/add_expense.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if (data.success) {
            showModalMessage('expenseMessage', data.message, 'success');
            setTimeout(() => {
                closeExpenseModal();
                loadDashboardData();
                loadExpenses();
            }, 1500);
        } else {
            showModalMessage('expenseMessage', data.message, 'error');
        }
    } catch (error) {
        showModalMessage('expenseMessage', 'An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
});

// ===================================
// EXPENSE TABLE FUNCTIONS
// ===================================

// Function to load and display expenses
async function loadExpenses() {
    try {
        const response = await fetch('backend/get_expenses.php');
        const data = await response.json();

        if (data.success) {
            displayExpenses(data.expenses);
        }
    } catch (error) {
        console.error('Error loading expenses:', error);
    }
}

// Function to display expenses in table
function displayExpenses(expenses) {
    const tbody = document.getElementById('expenseTableBody');
    
    if (expenses.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align: center;">No expenses found</td></tr>';
        return;
    }

    tbody.innerHTML = '';
    
    expenses.forEach(expense => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${expense.formatted_date}</td>
            <td>${expense.category}</td>
            <td>₹${expense.amount.toFixed(2)}</td>
            <td>${expense.description || '-'}</td>
            <td>
                <button class="btn btn-edit" onclick="editExpense(${expense.id}, '${expense.category}', ${expense.amount}, '${expense.description || ''}', '${expense.expense_date}')">Edit</button>
                <button class="btn btn-delete" onclick="deleteExpense(${expense.id})">Delete</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// ===================================
// EDIT EXPENSE FUNCTIONS
// ===================================

// Function to show edit expense modal
function editExpense(id, category, amount, description, date) {
    document.getElementById('editExpenseModal').style.display = 'block';
    document.getElementById('edit_expense_id').value = id;
    document.getElementById('edit_expense_category').value = category;
    document.getElementById('edit_expense_amount').value = amount;
    document.getElementById('edit_expense_description').value = description;
    document.getElementById('edit_expense_date').value = date;
}

// Close edit expense modal
function closeEditExpenseModal() {
    document.getElementById('editExpenseModal').style.display = 'none';
    document.getElementById('editExpenseForm').reset();
    clearModalMessage('editExpenseMessage');
}

// Handle edit expense form submission
document.getElementById('editExpenseForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch('backend/edit_expense.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if (data.success) {
            showModalMessage('editExpenseMessage', data.message, 'success');
            setTimeout(() => {
                closeEditExpenseModal();
                loadDashboardData();
                loadExpenses();
            }, 1500);
        } else {
            showModalMessage('editExpenseMessage', data.message, 'error');
        }
    } catch (error) {
        showModalMessage('editExpenseMessage', 'An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
});

// ===================================
// DELETE EXPENSE FUNCTION
// ===================================

// Function to delete expense
async function deleteExpense(expenseId) {
    if (!confirm('Are you sure you want to delete this expense?')) {
        return;
    }

    const formData = new FormData();
    formData.append('expense_id', expenseId);

    try {
        const response = await fetch('backend/delete_expense.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if (data.success) {
            loadDashboardData();
            loadExpenses();
        } else {
            alert(data.message);
        }
    } catch (error) {
        alert('An error occurred. Please try again.');
        console.error('Error:', error);
    }
}

// ===================================
// LOGOUT FUNCTION
// ===================================

// Function to logout user
async function logout() {
    if (!confirm('Are you sure you want to logout?')) {
        return;
    }

    try {
        const response = await fetch('backend/logout.php');
        const data = await response.json();

        if (data.success) {
            window.location.href = 'index.html';
        }
    } catch (error) {
        console.error('Error during logout:', error);
        window.location.href = 'index.html';
    }
}

// ===================================
// UTILITY FUNCTIONS
// ===================================

// Function to show message in modal
function showModalMessage(elementId, message, type) {
    const messageBox = document.getElementById(elementId);
    messageBox.textContent = message;
    messageBox.className = 'message-box ' + type;
    messageBox.style.display = 'block';
}

// Function to clear modal message
function clearModalMessage(elementId) {
    const messageBox = document.getElementById(elementId);
    messageBox.style.display = 'none';
    messageBox.textContent = '';
    messageBox.className = 'message-box';
}

// Close modals when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}

