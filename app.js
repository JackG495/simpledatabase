// document is the whole page and getbyid looks for the element with the id provided
const form = document.getElementById('add-form');
const deleteForm = document.getElementById('delete-form');
const editForm = document.getElementById('edit-form');

const list = document.getElementById('class-list');
const successMsg = document.getElementById('add-success');

// Finds the reset button and the holder for general (non-field) errors
const resetBtn = document.getElementById('reset-btn');
const generalError = document.getElementById('add-general-error');

// Wipes every old message before a new attempt
function clearMessages(scope = form) {
  scope.querySelectorAll('.error').forEach(el => { el.textContent = ''; });
  // Also empties the general error and the success message
  generalError.textContent = '';
  successMsg.textContent = '';
}

// Defines a function for showing errors
function showErrors(errors, scope = form) {
  // Loops through the different error fields
  for (const field in errors) {
    const holder = scope.querySelector(`.error[data-for="${field}"]`);
    if (holder) {
      holder.textContent = errors[field];
    } else {
      generalError.textContent = errors[field];
    }
  }
}

// Runs when the reset button is clicked
// async because it has to wait for the server's reply
resetBtn.addEventListener('click', async () => {
  // Shows an OK / Cancel pop-up, and if they press Cancel the function stops here
  if (!confirm('Reset the table to the original classes? Everything you added or changed will be lost.')) {
    return;
  }

  // Clears any previous messages
  clearMessages();

  try {
    // Sends a POST to reset.php, with no body because the server needs no data
    const response = await fetch('reset.php', { method: 'POST' });
    // Reads the servers reply and converts the JSON text into a javascript object
    const result = await response.json();

    if (result.ok) {
      await refreshTable();
      successMsg.textContent = 'Table reset.';
    } else {
      // The server reported a problem, so show it
      showErrors(result.errors);
    }
  } catch (err) {
    // Runs if the network fails or the reply wasn't valid JSON
    generalError.textContent = 'Could not reach the server. Please try again.';
  }
});

function addRowToList(c) {
  const tr = document.createElement('tr');

  const values = [
    c.class_id,
    c.class_code,
    c.class_name,
    c.class_description,
    c.year_completed,
    'Semester ' + c.semester_completed,
  ];

  values.forEach(value => {
    const td = document.createElement('td');
    td.textContent = value;
    tr.appendChild(td);
  });

  list.appendChild(tr);
}

// Asks the server for the current rows and redraws the whole table
async function refreshTable() {
  // No options needed, fetch defaults to a GET request
  const response = await fetch('list.php');
  // Reads the servers reply and converts the JSON text into a javascript object
  const result = await response.json();

  if (result.ok) {
        // Clears all existing rows from the table
        list.replaceChildren();

        // Loops through the returned classes and adds each one
        result.rows.forEach(addRowToList);
  } else {
    showErrors(result.errors);
  }
}

// addEventListener('submit') means run this function when the event occurs
form.addEventListener('submit', async (event) => {
    // This is the line that stops the default way a page handles submits 
    // meaning that it prevents the form being reloaded
    event.preventDefault();
    // Clears any previous error messages
    clearMessages();
    console.log("Caught submission and page didn't reload")

    // Since the page reload is cancelled it now no longer reads the form attributes and methods
    // meaning that we have to rebuild it ourselves
    const response = await fetch('add.php', { // Where to send it (What action="") does
        method: 'POST',                       // how to send it (what method="") does
        body: new FormData(form),             // What to send (the data in the form we would usually send)
    });
    // Reads the servers reply and converts the JSON text into a javascript object
    const result = await response.json();
    if (result.ok) {
        await refreshTable();
        form.reset();
        successMsg.textContent = 'Class added.';
    } else {
        showErrors(result.errors);
    }
})

deleteForm.addEventListener('submit', async (event) =>{
    event.preventDefault();
    clearMessages(deleteForm);

    try {
        const response = await fetch('delete.php', {
            method: 'POST',
            body: new FormData(deleteForm),
        });
        const result = await response.json();

        if (result.ok) {
            await refreshTable();
            deleteForm.reset();
            successMsg.textContent = 'Class deleted.';
        } else {
            showErrors(result.errors, deleteForm);
        }
    } catch (err) {
        generalError.textContent = 'Could not reach the server. Please try again.';
    }
});

editForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    // Clears messages inside the edit form only
    clearMessages(editForm);

    try {
        const response = await fetch('edit.php', {
            method: 'POST',
            body: new FormData(editForm),
        });
        const result = await response.json();

        if (result.ok) {
            await refreshTable();
            editForm.reset();
            successMsg.textContent = 'Class updated.';
        } else {
            // Passing editForm means errors land in the edit form's holders, not the add form's
            showErrors(result.errors, editForm);
        }
    } catch (err) {
        generalError.textContent = 'Could not reach the server. Please try again.';
    }
});

refreshTable();