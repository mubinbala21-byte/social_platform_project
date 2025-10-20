// js/main.js
document.addEventListener('DOMContentLoaded', function(){
  // image preview for register/profile/post
  const profilePicInput = document.getElementById('profilePicInput');
  if (profilePicInput) {
    profilePicInput.addEventListener('change', function(e){
      const preview = document.getElementById('preview');
      preview.innerHTML = '';
      const file = this.files[0];
      if (file) {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.onload = () => URL.revokeObjectURL(img.src);
        img.className = 'preview-img';
        preview.appendChild(img);
      }
    });
  }

  const postImageInput = document.getElementById('postImageInput');
  if (postImageInput) {
    postImageInput.addEventListener('change', function(){
      const preview = document.getElementById('postPreview');
      preview.innerHTML = '';
      const file = this.files[0];
      if (file) {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.onload = () => URL.revokeObjectURL(img.src);
        img.className = 'preview-img';
        preview.appendChild(img);
      }
    });
  }

  // live search
  const live = document.getElementById('liveSearch');
  if (live) {
    const results = document.getElementById('searchResults');
    let timer = null;
    live.addEventListener('input', function(){
      clearTimeout(timer);
      const q = this.value.trim();
      if (q.length < 2) {
        results.innerHTML = '';
        return;
      }
      timer = setTimeout(() => {
        fetch('ajax/search_users.php?q=' + encodeURIComponent(q))
          .then(r => r.json())
          .then(data => {
            results.innerHTML = '';
            if (data.length === 0) { results.innerHTML = '<div class="no-results">No users found</div>'; return; }
            data.forEach(u => {
              const d = document.createElement('div');
              d.className = 'search-item';
              d.innerHTML = '<a href="profile.php?u=' + u.id + '">' + (u.fullname ? u.fullname : u.email) + ' <small>(' + u.email + ')</small></a>';
              results.appendChild(d);
            });
          });
      }, 300);
    });
  }
});
