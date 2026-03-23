// Mobile menu toggle
const menuToggle = document.getElementById("menuToggle");
const navMenu = document.getElementById("navMenu");

menuToggle.addEventListener("click", () => {
  menuToggle.classList.toggle("active");
  navMenu.classList.toggle("active");
});

  // Close menu when a link is clicked
  const navLinks = navMenu.querySelectorAll('a');
  navLinks.forEach(link => {
    link.addEventListener('click', function() {
      menuToggle.classList.remove('active');
      navMenu.classList.remove('active');
    });
  });


// Typing effect for hero subtitle
const text = "Web Developer | Programmer | Student";
let idx=0;
function typeText(){
  document.getElementById("typing").innerText = text.slice(0, idx);
  idx++;
  if(idx>text.length) idx=0;
  setTimeout(typeText,100);
}
typeText();

// Project Modal Data
const projects=[
  {title:"Student Management System", tech:"HTML, CSS, JavaScript", desc:"Manage student records efficiently.", link:"#"},
  {title:"Portfolio Website", tech:"HTML, CSS, JS", desc:"Showcase personal skills and projects.", link:"#"},
  {title:"Calculator App", tech:"JavaScript", desc:"Functional calculator app.", link:"#"}
];
function openModal(i){
  const modal=document.getElementById('projectModal');
  modal.style.display='flex';
  document.getElementById('modalTitle').innerText=projects[i].title;
  document.getElementById('modalTech').innerText=projects[i].tech;
  document.getElementById('modalDesc').innerText=projects[i].desc;
  document.getElementById('modalLink').href=projects[i].link;
}
function closeModal(){document.getElementById('projectModal').style.display='none';}
window.onclick=function(e){if(e.target==document.getElementById('projectModal')) closeModal();}

// Contact form submit with backend integration
document.getElementById('contactForm').addEventListener('submit', async function(e) {
  e.preventDefault();

  const submitBtn = this.querySelector('button[type="submit"]');
  const originalText = submitBtn.innerText;

  // Show loading state
  submitBtn.innerText = 'Sending...';
  submitBtn.disabled = true;

  try {
    const formData = new FormData(this);
    const data = {
      name: formData.get('name'),
      email: formData.get('email'),
      subject: formData.get('subject'),
      message: formData.get('message')
    };

    const response = await fetch('contact.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(data)
    });

    const result = await response.json();

    if (result.success) {
      showNotification('Message sent successfully! I\'ll get back to you soon.', 'success');
      this.reset();
    } else {
      showNotification(result.message || 'Failed to send message. Please try again.', 'error');
    }
  } catch (error) {
    console.error('Error:', error);
    showNotification('Network error. Please check your connection and try again.', 'error');
  } finally {
    // Reset button state
    submitBtn.innerText = originalText;
    submitBtn.disabled = false;
  }
});

// Notification system
function showNotification(message, type = 'info') {
  // Remove existing notification
  const existingNotification = document.querySelector('.notification');
  if (existingNotification) {
    existingNotification.remove();
  }

  // Create notification element
  const notification = document.createElement('div');
  notification.className = `notification ${type}`;
  notification.innerHTML = `
    <div class="notification-content">
      <span class="notification-icon">${type === 'success' ? '✓' : type === 'error' ? '✕' : 'ℹ'}</span>
      <span class="notification-message">${message}</span>
    </div>
  `;

  // Add to page
  document.body.appendChild(notification);

  // Show notification
  setTimeout(() => notification.classList.add('show'), 100);

  // Auto-hide after 5 seconds
  setTimeout(() => {
    notification.classList.remove('show');
    setTimeout(() => notification.remove(), 300);
  }, 5000);
}