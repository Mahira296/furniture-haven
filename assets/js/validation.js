function isValidEmail(email) {
  return /^(?:[a-zA-Z0-9_'^&\/+-])+(?:\.(?:[a-zA-Z0-9_'^&\/+-])+)*@(?:(?:[a-zA-Z0-9-])+\.)+[a-zA-Z]{2,}$/.test(email);
}

function isValidPhone(phone) {
  return /^\d{10}$/.test(phone);
}

function isStrongPassword(password) {
  return typeof password === 'string' && password.length >= 6;
}

function showFieldError(input, message) {
  const helpId = input.name + "-help";
  let help = document.getElementById(helpId);
  if (!help) {
    help = document.createElement('div');
    help.id = helpId;
    help.className = 'mt-1 alert error';
    input.insertAdjacentElement('afterend', help);
  }
  input.classList.add('error');
  help.textContent = message;
}

function clearFieldError(input) {
  input.classList.remove('error');
  const help = document.getElementById(input.name + "-help");
  if (help) help.remove();
}

export function attachSignupValidation(form) {
  if (!form) return;
  form.addEventListener('submit', (e) => {
    let valid = true;
    const fullName = form.querySelector('input[name="full_name"]');
    const username = form.querySelector('input[name="username"]');
    const email = form.querySelector('input[name="email"]');
    const phone = form.querySelector('input[name="phone"]');
    const password = form.querySelector('input[name="password"]');

    [fullName, username, email, phone, password].forEach(clearFieldError);

    if (!fullName.value.trim()) { showFieldError(fullName, 'Full name is required'); valid = false; }
    if (!username.value.trim()) { showFieldError(username, 'Username is required'); valid = false; }
    if (!isValidEmail(email.value)) { showFieldError(email, 'Enter a valid email'); valid = false; }
    if (!isValidPhone(phone.value)) { showFieldError(phone, 'Enter a 10-digit phone number'); valid = false; }
    if (!isStrongPassword(password.value)) { showFieldError(password, 'Password must be at least 6 characters'); valid = false; }

    if (!valid) e.preventDefault();
  });
}
