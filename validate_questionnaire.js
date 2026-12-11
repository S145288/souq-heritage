/* ============================================================
   validate_questionnaire.js  (Member A)
   Validates the Questionnaire form BEFORE it is sent to PHP.
   It is connected to the form with:
     <form id="questionnaireForm" action="process_questionnaire.php"
           method="post" onsubmit="return validateQuestionnaire();" novalidate>
   If the function returns false, the form is NOT submitted.
   Bootstrap classes used: is-invalid (red) / is-valid (green).
   ============================================================ */
function validateQuestionnaire() {
  var isValid = true;   // stays true only if every field passes

  // Helper: shows a red error message (or green tick if message is "")
  function check(fieldId, errorId, message) {
    var field = document.getElementById(fieldId);
    var errorBox = document.getElementById(errorId);
    if (message !== "") {
      field.classList.add("is-invalid");      // red border
      field.classList.remove("is-valid");
      errorBox.textContent = message;         // show the message near the field
      isValid = false;                        // block the submission
    } else {
      field.classList.remove("is-invalid");
      field.classList.add("is-valid");        // green border
      errorBox.textContent = "";
    }
  }

  // Read the values (trim() removes spaces at the start and end)
  var name     = document.getElementById("fullName").value.trim();
  var email    = document.getElementById("email").value.trim();
  var phone    = document.getElementById("phone").value.trim();
  var category = document.getElementById("category").value;
  var comments = document.getElementById("comments").value.trim();
  var ratingInput = document.querySelector('input[name="rating"]:checked');

  // 1) FULL NAME: required + length range + regular expression
  if (name === "") {
    check("fullName", "fullNameError", "Please enter your full name.");
  } else if (name.length < 3 || name.length > 50) {
    check("fullName", "fullNameError", "Name must be between 3 and 50 characters.");
  } else if (!/^[A-Za-z\u0600-\u06FF]+(\s[A-Za-z\u0600-\u06FF]+)+$/.test(name)) {
    // letters only (English or Arabic), at least two words
    check("fullName", "fullNameError", "Use letters only and enter first and last name.");
  } else {
    check("fullName", "fullNameError", "");
  }

  // 2) EMAIL: required + pattern  (text@domain.ext)
  if (email === "") {
    check("email", "emailError", "Please enter your email.");
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
    check("email", "emailError", "Enter a valid email, for example name@example.com.");
  } else {
    check("email", "emailError", "");
  }

  // 3) PHONE: required + Omani mobile pattern
  //    optional +968 or 00968, then 8 digits starting with 9 or 7
  if (phone === "") {
    check("phone", "phoneError", "Please enter your phone number.");
  } else if (!/^(\+968|00968)?[79]\d{7}$/.test(phone)) {
    check("phone", "phoneError", "Enter an Omani mobile number, for example 96123456.");
  } else {
    check("phone", "phoneError", "");
  }

  // 4) CATEGORY (drop-down): a real option must be chosen
  if (category === "") {
    check("category", "categoryError", "Please choose a category.");
  } else {
    check("category", "categoryError", "");
  }

  // 5) RATING (radio buttons): one option must be selected
  var ratingError = document.getElementById("ratingError");
  if (!ratingInput) {
    ratingError.textContent = "Please select a rating.";
    ratingError.classList.add("d-block");     // radios need d-block to show the message
    isValid = false;
  } else {
    ratingError.textContent = "";
    ratingError.classList.remove("d-block");
  }

  // 6) COMMENTS: maximum length + LOGICAL rule
  //    If the rating is 1 or 2, the customer must explain why (at least 10 characters)
  if (comments.length > 300) {
    check("comments", "commentsError", "Comments cannot exceed 300 characters.");
  } else if (ratingInput && parseInt(ratingInput.value) <= 2 && comments.length < 10) {
    check("comments", "commentsError", "Low rating: please tell us why (at least 10 characters).");
  } else {
    check("comments", "commentsError", "");
  }

  // If something is wrong, move the cursor to the first wrong field
  if (!isValid) {
    var firstBad = document.querySelector(".is-invalid");
    if (firstBad) { firstBad.focus(); }
  }

  return isValid;   // true = send to PHP, false = stay on the page
}
