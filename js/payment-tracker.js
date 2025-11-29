/**
 * Payment Tracking System for Bookly
 * Handles payment processing, tracking, and management
 */

class PaymentTracker {
    constructor() {
        this.payments = [];
        this.nextPaymentId = 1;
        this.init();
    }

    init() {
        this.loadPayments();
        this.generateNextPaymentId();
        this.setupEventListeners();
    }

    loadPayments() {
        try {
            this.payments = JSON.parse(localStorage.getItem('payments')) || [];
            console.log('Loaded payments:', this.payments.length);
        } catch (error) {
            console.error('Error loading payments:', error);
            this.payments = [];
        }
    }

    savePayments() {
        try {
            localStorage.setItem('payments', JSON.stringify(this.payments));
            console.log('Payments saved:', this.payments.length);
        } catch (error) {
            console.error('Error saving payments:', error);
        }
    }

    generateNextPaymentId() {
        if (this.payments.length > 0) {
            this.nextPaymentId = Math.max(...this.payments.map(p => p.id)) + 1;
        }
    }

    setupEventListeners() {
        // Listen for cart updates to enable/disable checkout
        window.addEventListener('storage', (e) => {
            if (e.key === 'cart') {
                this.updateCheckoutButton();
            }
        });

        // Listen for payment status updates
        document.addEventListener('paymentStatusChanged', (e) => {
            this.handlePaymentStatusChange(e.detail);
        });
    }

    updateCheckoutButton() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const checkoutBtn = document.getElementById('checkout-btn');
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);

        if (checkoutBtn) {
            checkoutBtn.disabled = totalItems === 0;
            checkoutBtn.textContent = totalItems === 0 ? 'Cart is Empty' : `Checkout (${totalItems} items)`;
        }
    }

    // Main payment processing function
    processPayment(paymentData) {
        const payment = {
            id: this.nextPaymentId++,
            userId: paymentData.userId || this.getCurrentUserId(),
            amount: paymentData.amount,
            currency: paymentData.currency || 'INR',
            status: 'pending',
            paymentMethod: paymentData.paymentMethod,
            items: paymentData.items,
            billingInfo: paymentData.billingInfo,
            createdAt: new Date().toISOString(),
            updatedAt: new Date().toISOString(),
            transactionId: this.generateTransactionId()
        };

        this.payments.push(payment);
        this.savePayments();

        console.log('Payment created:', payment);
        return payment;
    }

    generateTransactionId() {
        const timestamp = Date.now();
        const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
        return `TXN${timestamp}${random}`;
    }

    getCurrentUserId() {
        try {
            const user = JSON.parse(sessionStorage.getItem('user'));
            return user ? user.id || user.username : 'guest';
        } catch (error) {
            return 'guest';
        }
    }

    // Get payment by ID
    getPaymentById(paymentId) {
        return this.payments.find(payment => payment.id === paymentId);
    }

    // Get payments by user
    getPaymentsByUser(userId) {
        return this.payments.filter(payment => payment.userId === userId);
    }

    // Get payments by status
    getPaymentsByStatus(status) {
        return this.payments.filter(payment => payment.status === status);
    }

    // Update payment status
    updatePaymentStatus(paymentId, status, additionalData = {}) {
        const payment = this.getPaymentById(paymentId);
        if (payment) {
            payment.status = status;
            payment.updatedAt = new Date().toISOString();

            // Add additional data if provided
            Object.keys(additionalData).forEach(key => {
                payment[key] = additionalData[key];
            });

            this.savePayments();

            // Dispatch event for UI updates
