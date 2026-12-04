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

function makePopup(image) {
	return {
		hidden: true,
		close: makeCloseButton(),
		getAttribute(name) { return name === 'data-popup-image' ? image : null; },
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

const firstImage = 'https://example.test/uploads/promo-a.webp';
const secondImage = 'https://example.test/uploads/promo-b.webp';
const firstKey = 'be-popup-seen:' + firstImage;
const secondKey = 'be-popup-seen:' + secondImage;

const popup = makePopup(firstImage);
const storage = makeStorage();
run(popup, storage);

assert.strictEqual(popup.hidden, false, 'popup is shown on the first page open');
assert.strictEqual(storage.values[firstKey], '1', 'showing the popup records that this image has been seen');
assert.strictEqual(
	Object.prototype.hasOwnProperty.call(storage.values, 'be-popup-seen'),
	false,
	'a dismissal is scoped to its image, not a permanent global flag'
);

const nextPopup = makePopup(firstImage);
run(nextPopup, makeStorage(storage.values));

assert.strictEqual(nextPopup.hidden, true, 'popup stays hidden on later page opens with the same image');

const newImageStorage = makeStorage(storage.values);
const newImagePopup = makePopup(secondImage);
run(newImagePopup, newImageStorage);

assert.strictEqual(newImagePopup.hidden, false, 'uploading a new image shows the popup again');
assert.strictEqual(newImageStorage.values[secondKey], '1', 'the new image gets its own dismissal record');

const closedPopup = makePopup(firstImage);
const closeStorage = makeStorage({ [firstKey]: '1' });
closedPopup.hidden = false;
run(closedPopup, closeStorage);
closedPopup.close.click();

assert.strictEqual(closedPopup.hidden, true, 'the close icon hides the popup');
assert.strictEqual(closeStorage.values[firstKey], '1', 'closing keeps the popup dismissed');

const firstVisitClosePopup = makePopup(firstImage);
const firstVisitCloseStorage = makeStorage();
run(firstVisitClosePopup, firstVisitCloseStorage);
firstVisitClosePopup.close.click();

assert.strictEqual(firstVisitClosePopup.hidden, true, 'a first-visit close hides the popup');
assert.strictEqual(firstVisitCloseStorage.values[firstKey], '1', 'a first-visit close is remembered');

run(null, makeStorage());

const blockedPopup = makePopup(firstImage);
run(blockedPopup, makeStorage(null, true));

assert.strictEqual(blockedPopup.hidden, false, 'popup still shows when browser storage is unavailable');

console.log('All popup JavaScript tests passed.');
