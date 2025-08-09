// Log a submit message in the browser console
console.log("Your form is submitted");

document.querySelector("form").addEventListener("submit", function(e) {
    // Check if file exists
    
    const fileInput = document.getElementById("myfile");
    if (fileInput.files.length > 0) {
      const fileSize = fileInput.files[0].size / 1024 / 1024; // MB
      if (fileSize > 2) {
        alert("File must be less than 2 MB.");
        e.preventDefault(); // Stop submission
      }
    }
  });