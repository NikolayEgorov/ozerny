;"use strict"
class HttpRequest {
    constructor(preloader) {
        this.preloader = preloader;
    }

    request(url, data, type, success, error, withPreloader) {
        if (data === undefined) {
            this.preloader.hide();
            return false;
        }

        if(withPreloader) this.preloader.show();
        if (type === undefined) {
            type = 'get';
        }

        let successFunc = success, errorFunc = error;
        if (successFunc === undefined) {
            successFunc = 'ajaxSuccess';
        }
        if (errorFunc === undefined) {
            errorFunc = 'ajaxError';
        }

        let options = {success: window.ajaxSuccess};
        if (typeof successFunc === 'function') {
            options.success = successFunc;
        } else {
            options.success = window[successFunc];
        }

        options.error = window.ajaxError;
        if (typeof errorFunc === 'function') {
            options.error = errorFunc;
        } else {
            options.error = window[errorFunc];
        }

        let csrf = getElByQs('meta[name="csrf-token"]').getAttribute('content');

        let client = new XMLHttpRequest();
        client.open(type, url, true);
        client.setRequestHeader('X-CSRF-TOKEN', csrf);
        client.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        client.onload = function () {
            if (client.readyState === XMLHttpRequest.DONE) {
                if (client.status === 200) {
                    options.success(JSON.parse(client.responseText));
                } else {
                    options.error(JSON.parse(client.responseText));
                }
            }
        };
        client.onerror = function () {
            options.error(this.status);
        };

        if (!(data instanceof FormData)) {
            client.setRequestHeader('Content-type', 'application/json');
            data = JSON.stringify(data);
        }

        client.send(data);
    }
}

function ajaxSuccess(resp) {
    AppPreloader.hide()
    console.log(resp);
}
function ajaxError(r) {
    AppPreloader.hide()
    console.log(r);
}
const httpRequest = new HttpRequest(AppPreloader);
function http(url, data = {}, type = 'post', withPreloader = true) {
    return new Promise(function(resolve, reject) {
        httpRequest.request(url, data, type, resolve, reject, withPreloader);
    }).finally(function(){ AppPreloader.hide(); });
}
