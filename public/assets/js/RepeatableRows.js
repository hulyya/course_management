class RepeatableRows {
    constructor(button) {
        this.name      = button.dataset.repeatAdd;
        this.container = document.querySelector(`[data-repeat-container="${this.name}"]`);
        this.template  = document.querySelector(`[data-repeat-template="${this.name}"]`);
        this.index     = 0;

        if (this.container && this.template) {
            button.addEventListener('click', () => this.addRow());
        }
    }

    addRow() {
        const html = this.template.innerHTML.replaceAll('__i__', this.index++);
        this.container.insertAdjacentHTML('beforeend', html);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-repeat-add]').forEach(button => new RepeatableRows(button));
});