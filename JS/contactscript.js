document.addEventListener('DOMContentLoaded', function() {
  
  const form = document.getElementById('form');
  const Subject = document.getElementById('Subject');
  const Message = document.getElementById('Message');
  const errorMessage = document.getElementById('errorMessage');

  form.addEventListener('submit', function(event) {
      
      event.preventDefault();

      
      errorMessage.textContent = '';

    
      if (Subject.value.trim() === '') {
          errorMessage.textContent = 'Subject is required';
          return;
      }

      
      if (Message.value.trim() === '') {
          errorMessage.textContent = 'Message is required';
          return;
      }
      

      
      form.submit();
  });
});

    