// Form submission handler
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('registerForm');
  const loadingOverlay = document.getElementById('loadingOverlay');
  
  if (form) {
    form.addEventListener('submit', async function(e) {
      e.preventDefault();
      
      const submitBtn = form.querySelector('.submit-btn');
      const originalBtnText = submitBtn.textContent;
      
      // Show loading overlay
      loadingOverlay.classList.add('active');
      
      // Disable button
      submitBtn.disabled = true;
      submitBtn.textContent = 'Submitting...';
      
      const formData = new FormData(form);
      
      // Add CSRF token from meta tag if available
      const csrfToken = document.querySelector('meta[name="csrf-token"]');
      if (csrfToken) {
        formData.append('csrf_token', csrfToken.getAttribute('content'));
      }
      
      try {
        const response = await fetch('./api/submit_interest.php', {
          method: 'POST',
          body: formData
        });
        
        const data = await response.json();
        
        // Hide loading overlay
        loadingOverlay.classList.remove('active');
        
        if (data.success) {
          form.innerHTML = `
            <div style="text-align: center; padding: 3rem 1rem;">
              <div style="font-size: 3rem; margin-bottom: 1rem;">\u2713</div>
              <h3 style="color: #00d9ff; margin-bottom: 1rem; font-size: 1.5rem;">Thank You!</h3>
              <p style="color: rgba(255,255,255,0.8); font-size: 1.1rem;">
                We'll notify you when OnaTrack launches.
              </p>
            </div>
          `;
        } else {
          alert(data.message || 'An error occurred. Please try again.');
          submitBtn.disabled = false;
          submitBtn.textContent = originalBtnText;  
        }
      } catch (error) {
        console.error('Form submission error:', error);
        loadingOverlay.classList.remove('active');
        alert('Network error. Please check your connection and try again.');
        submitBtn.disabled = false;
        submitBtn.textContent = originalBtnText;
      }
    });
  }
});



// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    const href = this.getAttribute('href');

    // Only smooth-scroll if the href is a real anchor on the page
    if (!href.startsWith("#")) return;
    if (href.length <= 1) return;
    if (!document.querySelector(href)) return;

    e.preventDefault();
    document.querySelector(href).scrollIntoView({
      behavior: 'smooth',
      block: 'start'
    });

    history.pushState(null, null, href);
  });
});




function showAddedPopup(event) {
    event.preventDefault();

    const button = event.currentTarget;
    const url = button.href + "&ajax=1";

    fetch(url)
        .then(res => res.json())
        .then(data => {
            if (data.success) {

                const bubble = document.querySelector(".cart-count");
                if (bubble) {
                    bubble.textContent = data.cart_count;
                } else if (data.cart_count > 0) {
                    const cartBtn = document.querySelector(".nav-cart-button");
                    if (cartBtn) {
                        const newBubble = document.createElement("span");
                        newBubble.className = "cart-count";
                        newBubble.textContent = data.cart_count;
                        cartBtn.appendChild(newBubble);
                    }
                }

                showToast("Added to cart \u2713");
            }
        })
        .catch(err => console.error("Add to cart error:", err));
}



function showToast(message) {
    const toast = document.createElement("div");
    toast.className = "toast";
    toast.textContent = message;

    document.body.appendChild(toast);

    setTimeout(() => toast.classList.add("show"), 10);

    setTimeout(() => {
        toast.classList.remove("show");
        setTimeout(() => toast.remove(), 300);
    }, 2000);
}





