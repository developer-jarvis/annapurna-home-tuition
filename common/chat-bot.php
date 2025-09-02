<style>
    /* Left: Floating buttons */
    .left-chat-wrap {
        position: fixed;
        left: 20px;
        bottom: 20px;
        z-index: 9999;
        font-family: Arial, sans-serif;
    }

    .floating-buttons {
        display: flex;
        flex-direction: column;
        gap: 10px;
        align-items: center;
    }

    .float-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: transparent;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
        cursor: pointer;
        text-decoration: none;
        font-size: 22px;
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .float-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.14);
    }

    .float-btn[data-label]:hover::after {
        content: attr(data-label);
        position: absolute;
        left: 64px;
        padding: 6px 10px;
        border-radius: 8px;
        background: #111;
        color: #fff;
        font-size: 13px;
        white-space: nowrap;
    }

    @media (max-width:640px) {
        .float-btn[data-label]:hover::after {
            display: none
        }
    }
</style>

<!-- Left: Call + WhatsApp -->
<div class="left-chat-wrap" aria-hidden="false">
    <div class="floating-buttons" role="group" aria-label="Contact shortcuts">
        <a id="callBtn" class="float-btn" href="tel:+919798125224" data-label="Call us"
            aria-label="Call Annapurna Home Tuition">
            <img src="assets/images/user/call.gif" alt="call now" class="img-fluid" style="max-width:50px;">
        </a>
        <a id="waBtn" class="float-btn" href="https://wa.me/919334196844?text=Hi%20Annapurna%20Home%20Tuition"
            target="_blank" rel="noopener noreferrer" data-label="WhatsApp" aria-label="WhatsApp message">
            <img src="assets/images/user/whatsapp.webp" alt="whatsapp us" class="img-fluid" style="max-width:50px;">
        </a>
    </div>
</div>

<script>
    (function () {
        // Put your numbers here
        const PHONE_NUMBER = '+919798125224';
        const WHATSAPP_NUMBER = '919334196844';

        // Update anchors
        const callBtn = document.getElementById('callBtn');
        const waBtn = document.getElementById('waBtn');
        if (callBtn) callBtn.href = `tel:${PHONE_NUMBER}`;
        if (waBtn) waBtn.href = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent('Hi Annapurna Home Tuition')}`;
    })();
</script>