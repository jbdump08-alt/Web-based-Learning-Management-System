document.addEventListener('DOMContentLoaded', function () {
  // Module upload area
  const uploadArea = document.getElementById('uploadArea');
  const moduleFile = document.getElementById('moduleFile');

  if (uploadArea && moduleFile) {
    uploadArea.addEventListener('click', () => moduleFile.click());
    uploadArea.addEventListener('dragover', (e) => e.preventDefault());
    uploadArea.addEventListener('drop', (e) => {
      e.preventDefault();
      const file = e.dataTransfer.files[0];
      if (file) moduleFile.files = e.dataTransfer.files;
    });
  }

  // Video upload area
  const videoArea = document.getElementById('videoUploadArea');
  const videoFile = document.getElementById('videoFile');
  if (videoArea && videoFile) {
    videoArea.addEventListener('click', () => videoFile.click());
    videoArea.addEventListener('dragover', (e) => e.preventDefault());
    videoArea.addEventListener('drop', (e) => {
      e.preventDefault();
      const file = e.dataTransfer.files[0];
      if (file) videoFile.files = e.dataTransfer.files;
    });
  }

  // Simple form handlers (placeholders)
  const moduleForm = document.getElementById('moduleUploadForm');
  if (moduleForm) {
    moduleForm.addEventListener('submit', (e) => {
      e.preventDefault();
      alert('Module uploaded (demo). Implement backend upload route to save file.');
    });
  }

  const videoForm = document.getElementById('videoUploadForm');
  if (videoForm) {
    videoForm.addEventListener('submit', (e) => {
      e.preventDefault();
      alert('Video uploaded (demo). Implement backend upload route to save file.');
    });
  }
});
