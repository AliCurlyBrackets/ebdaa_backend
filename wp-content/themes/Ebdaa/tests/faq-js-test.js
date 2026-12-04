const fs = require('fs');
const vm = require('vm');
const assert = require('assert');

function makeElement(id, attrs) {
	const classes = new Set();
	return {
		id: id || '',
		attrs: attrs || {},
		innerHTML: '',
		textContent: '',
		offsetTop: 0,
		style: { setProperty() {} },
		listeners: {},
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
			values: classes,
		},
		getAttribute(name) { return this.attrs[name] === undefined ? '' : this.attrs[name]; },
		setAttribute(name, value) { this.attrs[name] = value; },
		closest(selector) { return selector === '.q > button' ? this : null; },
		querySelector() { return null; },
		querySelectorAll() { return []; },
		addEventListener(type, fn) { (this.listeners[type] = this.listeners[type] || []).push(fn); },
		appendChild(child) { this.children.push(child); },
		scrollIntoView() {},
	};
}

function makeQuestion(id, isOpen) {
	const question = makeElement(id);
	if (isOpen) question.classList.add('open');
	const button = makeElement(id + '-button');
	button.parentNode = question;
	return { question, button };
}

const questions = [
	makeQuestion('q1', true),
	makeQuestion('q2', false),
	makeQuestion('q3', false),
];
const questionElements = questions.map((entry) => entry.question);
const questionButtons = questions.map((entry) => entry.button);

const byId = {};
['hd', 'bg', 'mn', 'pg', 'hposts', 'fm'].forEach((id) => { byId[id] = makeElement(id); });
byId.mn.children = [
	makeElement('nav-home', { href: '#home' }),
	makeElement('nav-faq', { href: '#faq' }),
];

const faq = makeElement('faq');
faq.querySelectorAll = (selector) => (selector === '.q' ? questionElements : []);
byId['faq .faq'] = faq;

const document = {
	documentElement: makeElement('html'),
	addEventListener() {},
	querySelector(selector) {
		return byId[selector.replace('#', '')] || null;
	},
	querySelectorAll(selector) {
		if (selector === '#mn a') return byId.mn.children;
		if (selector === '.q button') return questionButtons;
		if (selector === '.q') return questionElements;
		return [];
	},
};

function IntersectionObserver() {}
IntersectionObserver.prototype.observe = function () {};
IntersectionObserver.prototype.unobserve = function () {};

const sandbox = {
	document,
	console,
	window: { IntersectionObserver },
	scrollY: 0,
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

assert.strictEqual(error, null, 'home.js must finish initialising on the home page: ' + (error && error.message));

function clickQuestion(button) {
	const handlers = faq.listeners.click || [];
	assert.strictEqual(handlers.length, 1, 'FAQ container receives a click handler');
	handlers.forEach((handler) => handler({ target: button, stopPropagation() {} }));
}

clickQuestion(questionButtons[1]);
assert.strictEqual(questionElements[0].classList.contains('open'), false, 'opening another FAQ closes the previous answer');
assert.strictEqual(questionElements[1].classList.contains('open'), true, 'clicking a FAQ opens its answer');

clickQuestion(questionButtons[1]);
assert.strictEqual(questionElements[1].classList.contains('open'), false, 'clicking an open FAQ closes its answer');

clickQuestion(questionButtons[2]);
clickQuestion(questionButtons[0]);
assert.strictEqual(questionElements[0].classList.contains('open'), true, 'reopening a FAQ works after another one was closed');
assert.strictEqual(questionElements[2].classList.contains('open'), false, 'only one FAQ answer stays open');

console.log('All FAQ JavaScript tests passed.');
