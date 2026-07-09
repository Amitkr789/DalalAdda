(function() {
    // --- SIRF YAHAN NUMBER BADLEIN ---
    const config = {
        mobileNumber: "916391563384", // Country code ke saath (bina + ke)
        whatsappMessage: "Hello! I need service from https://shivanixp.com/"
    };
    // --------------------------------

    // HTML Structure generate karna
    const widgetHtml = `
        <div class="floating-contact-wrap">
            <a href="tel:+${config.mobileNumber}" class="floating-btn f-call" title="Call Now">
                <i class="fa fa-phone"></i>
            </a>
            <a href="https://wa.me/${config.mobileNumber}?text=${encodeURIComponent(config.whatsappMessage)}" 
               class="floating-btn f-whatsapp" 
               target="_blank" 
               title="WhatsApp">
                <i class="fa fa-whatsapp"></i>
            </a>
        </div>
    `;

    // Page load hone par body mein inject karna
    document.body.insertAdjacentHTML('beforeend', widgetHtml);
})();