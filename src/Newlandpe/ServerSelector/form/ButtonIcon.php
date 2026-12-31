<?php

/*
 *
 *  ____                           ____       _           _
 * / ___|  ___ _ ____   _____ _ __/ ___|  ___| | ___  ___| |_ ___  _ __
 * \___ \ / _ \ '__\ \ / / _ \ '__\___ \ / _ \ |/ _ \/ __| __/ _ \| '__|
 *  ___) |  __/ |   \ V /  __/ |   ___) |  __/ |  __/ (__| || (_) | |
 * |____/ \___|_|    \_/ \___|_|  |____/ \___|_|\___|\___|\__\___/|_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author Serhii Cherneha
 * @link https://chernega.eu.org/
 *
 *
 */

declare(strict_types=1);

namespace Newlandpe\ServerSelector\form;

/** A SimpleForm button icon, expressed as an empty value, resource-pack path, or HTTP(S) URL. */
final class ButtonIcon{

	public const NONE = -1;
	public const PATH = 0;
	public const URL = 1;

	private function __construct(private string $value){}

	public static function fromString(string $value) : self{
		return new self(trim($value));
	}

	public function isEmpty() : bool{
		return $this->value === "";
	}

	public function formApiType() : int{
		if($this->isEmpty()){
			return self::NONE;
		}
		return preg_match('#^https?://#i', $this->value) === 1 ? self::URL : self::PATH;
	}

	public function data() : string{
		return $this->value;
	}

	/** @return array{type: "path"|"url", data: string}|null */
	public function toFormImage() : ?array{
		if($this->isEmpty()){
			return null;
		}
		return [
			"type" => $this->formApiType() === self::URL ? "url" : "path",
			"data" => $this->value
		];
	}
}
