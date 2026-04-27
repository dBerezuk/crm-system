const avatarUpload = document.getElementById('avatar-file'),
      avatarImg = document.getElementById('avatar-img');

avatarUpload.addEventListener('change', (e) => {
        const file = e.target.files[0];
        const url = URL.createObjectURL(file);
    
        avatarImg.src = url;
});   