// Alpine.js POS Cart Store
document.addEventListener('alpine:init', () => {
    Alpine.store('cart', {
        items: [],
        
        get count() {
            return this.items.reduce((sum, item) => sum + item.quantity, 0);
        },
        
        get total() {
            return this.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },
        
        get isEmpty() {
            return this.items.length === 0;
        },
        
        add(productId, productName, productPrice) {
            const existing = this.items.find(item => item.product_id === productId);
            
            if (existing) {
                existing.quantity++;
            } else {
                this.items.push({
                    product_id: productId,
                    name: productName,
                    price: parseFloat(productPrice),
                    quantity: 1
                });
            }
            
            Alpine.store('toast').show('success', `✓ ${productName} added to order!`);
        },
        
        remove(index) {
            const itemName = this.items[index].name;
            this.items.splice(index, 1);
            Alpine.store('toast').show('info', `${itemName} removed from cart`);
        },
        
        increase(index) {
            this.items[index].quantity++;
        },
        
        decrease(index) {
            if (this.items[index].quantity > 1) {
                this.items[index].quantity--;
            } else {
                this.remove(index);
            }
        },
        
        clear() {
            this.items = [];
            Alpine.store('toast').show('info', 'Cart cleared successfully');
        },
        
        getCartData() {
            return JSON.stringify(this.items.map(item => ({
                product_id: item.product_id,
                quantity: item.quantity,
                total: item.price * item.quantity
            })));
        }
    });
    
    Alpine.store('toast', {
        messages: [],
        
        show(type, message) {
            const id = Date.now();
            this.messages.push({ id, type, message });
            
            setTimeout(() => {
                this.messages = this.messages.filter(m => m.id !== id);
            }, 3000);
        }
    });
    
    Alpine.store('modal', {
        show: false,
        title: '',
        message: '',
        callback: null,
        
        confirm(title, message, callback) {
            this.title = title;
            this.message = message;
            this.callback = callback;
            this.show = true;
        },
        
        close() {
            this.show = false;
            this.callback = null;
        },
        
        accept() {
            if (this.callback) this.callback();
            this.close();
        }
    });
});

function posApp() {
    return {
        showReceipt: false,
        
        addToCart(productId, productName, productPrice) {
            Alpine.store('cart').add(productId, productName, productPrice);
        },
        
        completeOrder() {
            const cart = Alpine.store('cart');
            if (cart.isEmpty) {
                Alpine.store('toast').show('error', 'Cart is empty');
                return;
            }
            
            Alpine.store('modal').confirm(
                'Confirm Order',
                `Complete this order?<br><br><strong>${cart.count} item(s)</strong> for <strong>₱${cart.total.toFixed(2)}</strong>`,
                () => {
                    document.getElementById('cart-data').value = cart.getCartData();
                    document.getElementById('checkout-form').submit();
                }
            );
        },
        
        clearCart() {
            const cart = Alpine.store('cart');
            if (cart.isEmpty) {
                Alpine.store('toast').show('info', 'Cart is already empty');
                return;
            }
            
            Alpine.store('modal').confirm(
                'Clear Cart',
                'Are you sure you want to clear the entire cart?',
                () => cart.clear()
            );
        }
    };
}
