const fs = require('fs');
const vm = require('vm');
const assert = require('assert');

const source = fs.readFileSync(__dirname + '/../assets/js/popup.js', 'utf8');

function makeCloseButton() {
	const listeners = {};
	return {
		listeners,
		addEventListener(type, fn) { (listeners[type] = listeners[type] || []).push(fn); },
		click() { (listeners.click || []).forEach((fn) => fn()); },
	};
}

function makePopup() {
	return {
		hidden: true,
		close: makeCloseButton(),
		querySelector(selector) { return selector === '.be-popup-close' ? this.close : null; },
	};
}

function makeStorage(seed, throwing) {
	const values = Object.assign({}, seed || {});
	return {
		values,
		getItem(key) {
			if (throwing) throw new Error('storage blocked');
			return Object.prototype.hasOwnProperty.call(values, key) ? values[key] : null;
		},
		setItem(key, value) {
			if (throwing) throw new Error('storage blocked');
			values[key] = value;
		},
	};
}

function run(popup, storage) {
	const document = { getElementById(id) { return id === 'be-popup' ? popup : null; } };
	const sandbox = { document, localStorage: storage, console };
	let error = null;
	try {
		vm.runInNewContext(source, sandbox, { filename: 'popup.js' });
	} catch (caught) {
		error = caught;
	}
	assert.strictEqual(error, null, 'popup.js must initialise without errors: ' + (error && error.message));
}

const popup = makePopup();
const storage = makeStorage();
run(popup, storage);

assert.strictEqual(popup.hidden, false, 'popup is shown on the first page open');
assert.strictEqual(storage.values['be-popup-seen'], '1', 'showing the popup records that it has been seen');

const nextPopup = makePopup();
run(nextPopup, makeStorage(storage.values));

assert.strictEqual(nextPopup.hidden, true, 'popup stays hidden on later page opens');

const closedPopup = makePopup();
const closeStorage = makeStorage({ 'be-popup-seen': '1' });
closedPopup.hidden = false;
run(closedPopup, closeStorage);
closedPopup.close.click();

assert.strictEqual(closedPopup.hidden, true, 'the close icon hides the popup');
assert.strictEqual(closeStorage.values['be-popup-seen'], '1', 'closing keeps the popup dismissed');

const firstVisitClosePopup = makePopup();
const firstVisitCloseStorage = makeStorage();
run(firstVisitClosePopup, firstVisitCloseStorage);
firstVisitClosePopup.close.click();

assert.strictEqual(firstVisitClosePopup.hidden, true, 'a first-visit close hides the popup');
assert.strictEqual(firstVisitCloseStorage.values['be-popup-seen'], '1', 'a first-visit close is remembered');

run(null, makeStorage());

const blockedPopup = makePopup();
run(blockedPopup, makeStorage(null, true));

assert.strictEqual(blockedPopup.hidden, false, 'popup still shows when browser storage is unavailable');

console.log('All popup JavaScript tests passed.');
