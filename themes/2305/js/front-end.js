function ajaxGet(url, callback, blocked = false) {
    let xhr = new XMLHttpRequest();
    xhr.onload = function() {
        unblockUI();
        if (this.status == 200) {
            callback(JSON.parse(this.responseText));
        } else {
            showAlertBox('Oops', 'Something went wrong');
        }
    }
    xhr.timeout = REQUEST_TIMEOUT;
    xhr.ontimeout = function() {
        unblockUI();
        showAlertBox('Oops', 'Something went wrong');
    }
    xhr.open('GET', url, true);
    if (blocked == true) {
        blockUI();
    }
    xhr.send();
}

function ajaxPost(formElement, callback) {
    let xhr = new XMLHttpRequest();
    xhr.onload = function() {
        unblockUI();
        if (this.status == 200) {
            console.log(this.responseText);
            callback(JSON.parse(this.responseText));
        } else {
            showAlertBox('Oops', 'Something went wrong');
        }
    }
    xhr.timeout = REQUEST_TIMEOUT;
    xhr.ontimeout = function() {
        unblockUI();
        showAlertBox('Oops', 'Something went wrong');
    }
    xhr.open('POST', formElement.action, true);
    let formData = new FormData(formElement);
    blockUI();
    xhr.send(formData);
    event.preventDefault();
}

function toggleInvalidField(formId, result) {
    let divArray = document.querySelectorAll('#' + formId + ' div')
    for (let div of divArray) {
        div.classList.remove('invalid-field');
    }
    if (result.invalidElementId) {
        for (let elementId of result.invalidElementId) {
            document.getElementById(elementId + 'Div').classList.add('invalid-field');
        }
    }
}

const blockUIBox = document.getElementById('BlockUIBox');

function blockUI() {
    blockUIBox.style.display = 'block';
}

function unblockUI() {
    blockUIBox.style.display = 'none';
}

// alert box
const alertBox = new bootstrap.Modal('#AlertBox')
document.getElementById('AlertBox').addEventListener('hidden.bs.modal', function() {
    let targetUrl = document.getElementById('AlertBoxTargetUrl').value;
    if (targetUrl) {
        window.location.href = targetUrl;
    }
});
    function showAlertBox(title, body, targetUrl = null) {
    document.getElementById('AlertBoxTitle').innerText = title;
    document.getElementById('AlertBoxBody').innerText = body;
    document.getElementById('AlertBoxTargetUrl').value = targetUrl;
    alertBox.show();
}

// showAlertBox('title2', 'body2', 'https://www.google.com');
// showAlertBox('title1', 'body1');


// confirm box
const confirmBox = new bootstrap.Modal('#ConfirmBox')
document.getElementById('ConfirmBox').addEventListener('hidden.bs.modal', function() {
    let targetUrl = document.getElementById('ConfirmBoxTargetUrlCancel').value;
    if (targetUrl) {
        window.location.href = targetUrl;
    }
});
document.getElementById('ConfirmBoxButtonOK').addEventListener('pointerup', function() {
    let targetUrl = document.getElementById('ConfirmBoxTargetUrlOK').value;
    if (targetUrl) {
        window.location.href = targetUrl;
    }
    else {
        confirmBox.hide();
    }
});
function showConfirmBox(title, body, targetUrlOK = null, targetUrlCancel = null) {
    document.getElementById('ConfirmBoxTitle').innerText = title;
    document.getElementById('ConfirmBoxBody').innerText = body;
    document.getElementById('ConfirmBoxTargetUrlOK').value = targetUrlOK;
    document.getElementById('ConfirmBoxTargetUrlCancel').value = targetUrlCancel;
    confirmBox.show();
}

// showConfirmBox('Confirm', 'Body', 'https://www.google.com', 'https://www.youtube.com');
