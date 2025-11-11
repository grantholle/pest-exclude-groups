<?php

test('a group can be excluded', function () {
    dd('Test group one should be excluded');
    expect(true)->toBeTrue();
})->group('one');

test('another group can be excluded', function () {
    dd('Test group two should be excluded');
    expect(true)->toBeTrue();
})->group('two');
