;"use strict"

const DTATTR = 'data-type';
const DVATTR = 'data-value';
const NMATTR = 'name';
const DNATTR = 'data-' + NMATTR;

Element.prototype.isNodeList = function() {return false;};
NodeList.prototype.isNodeList = HTMLCollection.prototype.isNodeList = function() {return true;};

function getSelector(attribute, name) {
    return '['+attribute + '="' + name + '"]';
}
function getDtSelector(name) {
    return '['+DTATTR + '="' + name + '"]';
}
function getElByQs(selector) {
    return document.querySelector(selector);
}
function getElsByQs(selector) {
    return document.querySelectorAll(selector);
}
function getElById(id) {
    return document.getElementById(id);
}
function getElByNm(value) {
    return getElByQs(getSelector(NMATTR, value));
}
function getElsByNm(value) {
    return getElsByQs(getSelector(NMATTR, value));
}
function getElByClss(value) {
    return getElByQs('.' + value);
}
function getElsByClss(value) {
    return getElsByQs('.' + value);
}
function getElByDt(name) {
    return getElByQs(getDtSelector(name));
}
function getElsByDt(name) {
    return getElsByQs(getDtSelector(name));
}
function getElByDomElem(elem, parent = undefined) {
    let selector = elem.tagName;

    elem.getAttributeNames().map((attr) => {
        if(attr === 'class') {
            selector += '.' + Array.from(elem.classList).join('.')
        } else selector += '['+attr+'="'+elem.getAttribute(attr)+'"]';
    });

    if(parent !== undefined) return parent.querySelector(selector);
    return getElByQs(selector);
}
function getElsByDomElem(elem, parent = undefined) {
    let selector = elem.tagName;

    elem.getAttributeNames().map((attr) => {
        if(attr === 'class') {
            selector += '.' + Array.from(elem.classList).join('.')
        } else selector += '['+attr+'="'+elem.getAttribute(attr)+'"]';
    });

    if(parent !== undefined) return parent.querySelectorAll(selector);
    return getElsByQs(selector);
}
function addClass(elem, cls) {
    elem.classList.add(cls);
    return elem;
}
function removeClass(elem, cls) {
    elem.classList.remove(cls);
    return elem;
}
function hideBlocks(selector) {
    getElsByQs(selector).forEach((e) => {
        addClass(e, 'd-none');
    });
}
function elemNew(tagName) {
    return document.createElement(tagName);
}
function lstn(elemOrElems, events, callback) {
    if(typeof elemOrElems === "string") {
        elemOrElems = getElsByQs(elemOrElems);
    }

    if(elemOrElems !== null && !elemOrElems.isNodeList()) {
        elemOrElems = getElsByDomElem(elemOrElems);
    }

    if(elemOrElems !== null) {
        Array.from(elemOrElems).map(function (el) {
            el.addEventListener(events, callback);
        });
    }
}
function elemReady(elemOrSelector, callback) {
    new Promise((resolve, reject) => {
        setTimeout(() => {
            let elem = elemOrSelector;
            if((typeof elemOrSelector) === 'string') {
                elem = getElByQs(elemOrSelector);
            }
            if(elem) return resolve(elem);

            return reject();
        }, 50);
    })
        .catch(() => {elemReady(elemOrSelector)})
        .then((elem) => { callback(elem) });
}
function html(elem, htmlString) {
    elem.innerHtml = '';

    let xmlDoc = (new DOMParser()).parseFromString(htmlString, 'text/html')
    elem = getElByDomElem(elem); elem.append(...xmlDoc.body.children);
}
