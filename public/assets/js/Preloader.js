;"use strict"
class Preloader {
    jqueryShow() {
        let status = true;

        try {
            if(this.status) {
                $.LoadingOverlay('show', {});
            } else {
                $.LoadingOverlay('hide', {});
            }
        } catch (e) {
            status = false;
        }

        return status;
    }
    jsShow() {
        let el = getElByDt('layout-preloader');

        if(el) {
            if(this.status) {
                el.classList.remove('d-none');
            } else {
                el.classList.add('d-none');
            }
        }
    }
    process() {
        if(! this.jqueryShow()) {
            this.jsShow();
        }
    }
    show() {
        this.status = true;
        this.process();
    }
    hide() {
        this.status = false;
        this.process();
    }
}
var AppPreloader = new Preloader();
