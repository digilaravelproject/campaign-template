<script>
(function () {
    const storageKey = @json($cartStorageKey);
    const importUrl = @json($cartImportUrl);
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    function cartItems() {
        let raw = [];
        try { raw = JSON.parse(localStorage.getItem(storageKey) || '[]'); } catch (_) {}
        return (Array.isArray(raw) ? raw : []).map(item => ({
            slug: item.slug || item.product_slug || item.handle,
            quantity: Number(item.qty || item.quantity || 1)
        })).filter(item => item.slug && item.quantity > 0);
    }

    async function continueToSecureCheckout(event) {
        event.preventDefault();
        event.stopImmediatePropagation();
        const items = cartItems();
        if (!items.length) {
            window.alert('Your cart is empty.');
            return;
        }

        const button = event.target.querySelector('[type="submit"]');
        if (button) button.disabled = true;
        try {
            const response = await fetch(importUrl, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf},
                body: JSON.stringify({items})
            });
            const data = await response.json();
            if (!response.ok || !data.ok) throw new Error(data.message || 'Unable to prepare checkout.');
            window.location.href = data.checkout_url;
        } catch (error) {
            window.alert(error.message || 'Unable to prepare checkout.');
            if (button) button.disabled = false;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('#vnCheckoutForm, [data-checkout-form], #prCheckoutForm');
        if (form) form.addEventListener('submit', continueToSecureCheckout, true);
    });
})();
</script>
