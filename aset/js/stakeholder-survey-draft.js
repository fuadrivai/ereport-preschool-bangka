(function () {
  'use strict';

  var notice = document.getElementById('survey-draft-notice');
  var completed = document.getElementById('survey-draft-completed');
  var form = document.getElementById('survey-form');

  function showNotice(message) {
    if (notice) {
      notice.textContent = message;
      notice.hidden = false;
    }
  }

  if (completed) {
    try {
      window.sessionStorage.removeItem(completed.getAttribute('data-draft-key'));
    } catch (error) {
      showNotice('Your survey was submitted, but the browser could not remove its local draft.');
    }
    return;
  }

  if (!form) return;

  var key = form.getAttribute('data-draft-key');
  var version = form.getAttribute('data-draft-version');
  var controls = Array.prototype.slice.call(form.querySelectorAll(
    '.question-card input[type="radio"], .question-card input[type="checkbox"], .question-card select, .question-card textarea'
  ));
  var storage;
  var unavailable = false;

  function storageFailed() {
    unavailable = true;
    showNotice('Browser storage is unavailable. Your draft will not be saved in this tab; please submit before closing or refreshing.');
  }

  function save() {
    if (unavailable) return;
    var values = controls.map(function (control) {
      return {
        name: control.name,
        type: control.type,
        value: control.value,
        checked: control.type === 'radio' || control.type === 'checkbox' ? control.checked : null
      };
    });
    try {
      storage.setItem(key, JSON.stringify({ version: version, values: values }));
    } catch (error) {
      storageFailed();
    }
  }

  try {
    storage = window.sessionStorage;
    var saved = storage.getItem(key);
    if (form.getAttribute('data-server-answers') === 'Y') {
      storage.removeItem(key);
      save();
    } else if (saved !== null) {
      var draft;
      try {
        draft = JSON.parse(saved);
      } catch (error) {
        draft = null;
      }
      var compatible = draft && draft.version === version && Array.isArray(draft.values)
        && draft.values.length === controls.length && draft.values.every(function (entry, index) {
          var control = controls[index];
          if (!entry || entry.name !== control.name || entry.type !== control.type || typeof entry.value !== 'string') return false;
          if (control.type === 'radio' || control.type === 'checkbox') {
            return entry.value === control.value && typeof entry.checked === 'boolean';
          }
          if (control.tagName === 'SELECT') {
            return Array.prototype.some.call(control.options, function (option) { return option.value === entry.value; });
          }
          return true;
        });
      if (!compatible) {
        storage.removeItem(key);
        showNotice('The survey questions changed or the saved draft is invalid. The previous draft was not restored.');
      } else {
        controls.forEach(function (control, index) {
          var entry = draft.values[index];
          if (control.type === 'radio' || control.type === 'checkbox') {
            control.checked = entry.checked;
          } else {
            control.value = entry.value;
          }
        });
        controls.forEach(function (control) {
          control.dispatchEvent(new Event('change', { bubbles: true }));
          if (control.tagName === 'TEXTAREA') control.dispatchEvent(new Event('input', { bubbles: true }));
        });
        showNotice('Your unfinished answers were restored from this tab.');
      }
    }
  } catch (error) {
    storageFailed();
  }

  form.addEventListener('input', save);
  form.addEventListener('change', save);
}());
