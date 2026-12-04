const fs = require('fs');
const vm = require('vm');
const assert = require('assert');

function makeElement() {
	const classes = new Set();
	return {
		innerHTML: '',
		textContent: '',
		offsetTop: 0,
		style: { setProperty() {} },
		children: [],
		classList: {
			add: (name) => classes.add(name),
			remove: (name) => classes.delete(name),
			contains: (name) => classes.has(name),
			toggle: (name, force) => {
				const on = force === undefined ? !classes.has(name) : !!force;
				on ? classes.add(name) : classes.delete(name);
				return on;
			},
		},
		getAttribute() { return ''; },
		setAttribute() {},
		closest(selector) { return selector === '.q > button' ? this : null; },
		querySelector() { return null; },
		querySelectorAll() { return []; },
		addEventListener() {},
		appendChild(child) { this.children.push(child); },
		scrollIntoView() {},
	};
}

const questions = [makeElement(), makeElement()];
questions[0].classList.add('open');
const buttons = questions.map((question) => {
	const button = makeElement();
	button.parentNode = question;
	return button;
});

const faq = makeElement();
faq.listeners = {};
faq.addEventListener = function (type, fn) { (this.listeners[type] = this.listeners[type] || []).push(fn); };
faq.querySelectorAll = function (selector) { return selector === '.q' ? questions : []; };

const document = {
	documentElement: makeElement(),
	addEventListener() {},
	querySelector(selector) {
		if (selector === '#bg') return null;
		if (selector === '#faq .faq') return faq;
		return makeElement();
	},
	querySelectorAll(selector) {
		if (selector === '.q button') return buttons;
		if (selector === '.q') return questions;
		return [];
	},
};

class IntersectionObserver {}

const sandbox = {
	document,
	console,
	scrollY: 100,
	innerWidth: 1000,
	innerHeight: 800,
	location: { hash: '' },
	localStorage: { getItem() { return null; }, setItem() {} },
	performance: { now() { return 0; } },
	requestAnimationFrame() {},
	matchMedia() { return { matches: false }; },
	addEventListener() {},
	setInterval() { return 0; },
	clearInterval() {},
	IntersectionObserver,
	P: [],
};

let error = null;
try {
	vm.runInNewContext(fs.readFileSync(__dirname + '/../assets/js/home.js', 'utf8'), sandbox, { filename: 'home.js' });
} catch (caught) {
	error = caught;
}

assert.notStrictEqual(error, null, 'home.js still throws when an unrelated section lacks its element');
assert.strictEqual((faq.listeners.click || []).length, 1, 'FAQ handler attaches before unrelated script code can throw');

function clickQuestion(button) {
	(faq.listeners.click || []).forEach((handler) => handler({ target: button, stopPropagation() {} }));
}

clickQuestion(buttons[1]);
assert.strictEqual(questions[0].classList.contains('open'), false, 'opening another FAQ closes the previous answer');
assert.strictEqual(questions[1].classList.contains('open'), true, 'clicking a FAQ opens its answer');

console.log('FAQ accordion survives an early script error.');
