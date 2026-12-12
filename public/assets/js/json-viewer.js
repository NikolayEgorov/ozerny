class JsonViewer {
    constructor(content, div, withTags = true) {
        this.withTags = withTags;
        this.content = content;
        this.contentDiv = div;

        this.init(content);
    }

    init() {
        this.initContent();

        let pre = elemNew('pre');
        pre.innerHTML = this.getContent();

        this.showingDiv = elemNew('div');
        this.showingDiv.className = "alert alert-dark alert-dismissible fade show response-block";
        this.showingDiv.setAttribute('role', 'alert');
        this.showingDiv.append(pre);
    }

    initContent() {
        if(typeof this.content === 'object') {
            this.content = JSON.stringify(this.content);
        }

        this.content = JSON.stringify(JSON.parse(this.content), undefined, 4);
    }

    getContent() {
        let json = this.content.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'), ths = this;
        return json.replace(/("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g, function (match) {
            var cls = 'number';
            if ((match.indexOf("https") + 1) || (match.indexOf("http") + 1)) {
                match = match.replace('"', "").replace('"', "").replace(" ", "");

                if(! ths.withTags) return match;
                return `<a class="btn btn-link" target="_blank" href=${match}>${match}</a>`;
            } else if (match.indexOf("@") + 1) {
                match = match.replace('"', "").replace('"', "").replace(" ", "");

                if(! ths.withTags) return match;
                return `<a class="btn btn-link" href=${match}>${match}</a>`;
            } else if (/^"/.test(match)) {
                if (/:$/.test(match)) {
                    cls = 'key';
                } else {
                    cls = 'string';
                }
            } else if (/true|false/.test(match)) {
                cls = 'boolean';
            } else if (/null/.test(match)) {
                cls = 'null';
            }
            return '<span class="' + cls + '">' + match + '</span>';
        });
    }

    show() {
        this.contentDiv.innerHTML = '';
        this.contentDiv.append(this.showingDiv);
    }
}
