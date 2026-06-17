import './bootstrap';
import Chart from 'chart.js/auto';

window.Chart = Chart;

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-auto-dismiss]').forEach((el) => {
    setTimeout(() => el.remove(), 3000);
  });

  const modal = document.querySelector('[data-confirm-modal]');
  if (modal) {
    const form = modal.querySelector('form');
    const name = modal.querySelector('[data-confirm-name]');
    document.querySelectorAll('[data-confirm-action]').forEach((button) => {
      button.addEventListener('click', () => {
        form.action = button.dataset.confirmAction;
        name.textContent = button.dataset.confirmName;
        modal.classList.remove('hidden');
      });
    });
    modal.querySelectorAll('[data-confirm-cancel]').forEach((button) => {
      button.addEventListener('click', () => modal.classList.add('hidden'));
    });
  }

  document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
      const input = document.querySelector(button.dataset.passwordToggle);
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
      button.textContent = input.type === 'password' ? 'Show' : 'Hide';
    });
  });

  document.querySelectorAll('[data-contact-fill]').forEach((button) => {
    button.addEventListener('click', () => {
      const subject = document.querySelector('#contact-subject');
      if (subject) subject.value = button.dataset.contactFill;
    });
  });
});
