<?php
/*
	File: misc.inc.php

	HTML Control Library - Miscellaneous Tags

	Title: xajax HTML control class library

	Please see <copyright.inc.php> for a detailed description, copyright
	and license information.
*/

/*
	@package xajax
	@version $Id: misc.inc.php,v 1.2 2009-06-12 22:09:49 vidaguren Exp $
	@copyright Copyright (c) 2005-2007 by Jared White & J. Max Wilson
	@copyright Copyright (c) 2008-2009 by Joseph Woolley, Steffen Konerow, Jared White  & J. Max Wilson
	@license http://www.xajaxproject.org/bsd_license.txt BSD License
*/

/*
	Section: Description
	
	This file contains the class declarations for the following HTML Controls:
	
	(whatever does not fit elsewhere)
	
	- object, param
	- a, img, button
	- area, map
	
	The following tags are deprecated as of HTML 4.01, therefore, they will not be
	supported:
	
	- applet, embed
*/

class clsObject extends xajaxControlContainer
{
	/** Alias PHP 4 (agregado por patch-pear-php8.php) */
	function clsObject(...$args) { return self::__construct(...$args); }
	function __construct($aConfiguration=array())
	{
		xajaxControlContainer::xajaxControlContainer('object', $aConfiguration);

		$this->sClass = '%block';
		$this->sEndTag = 'required';
	}
}

class clsParam extends xajaxControl
{
	/** Alias PHP 4 (agregado por patch-pear-php8.php) */
	function clsParam(...$args) { return self::__construct(...$args); }
	function __construct($aConfiguration=array())
	{
		xajaxControl::xajaxControl('param', $aConfiguration);

		$this->sClass = '%block';
	}
}

class clsAnchor extends xajaxControlContainer
{
	/** Alias PHP 4 (agregado por patch-pear-php8.php) */
	function clsAnchor(...$args) { return self::__construct(...$args); }
	function __construct($aConfiguration=array())
	{
		if (false == isset($aConfiguration['attributes']))
			$aConfiguration['attributes'] = array();
		if (false == isset($aConfiguration['attributes']['href']))
			$aConfiguration['attributes']['href'] = '#';
		
		xajaxControlContainer::xajaxControlContainer('a', $aConfiguration);

		$this->sClass = '%inline';
		$this->sEndTag = 'required';
	}

	function setEvent($sEvent, &$objRequest, $aParameters=array(), $sBeforeRequest='if (false == ', $sAfterRequest=') return false; ')
	{
		xajaxControl::setEvent($sEvent, $objRequest, $aParameters, $sBeforeRequest, $sAfterRequest);
	}
}

class clsImg extends xajaxControl
{
	/** Alias PHP 4 (agregado por patch-pear-php8.php) */
	function clsImg(...$args) { return self::__construct(...$args); }
	function __construct($aConfiguration=array())
	{
		xajaxControl::xajaxControl('img', $aConfiguration);

		$this->sClass = '%inline';
	}
}

class clsButton extends xajaxControlContainer
{
	/** Alias PHP 4 (agregado por patch-pear-php8.php) */
	function clsButton(...$args) { return self::__construct(...$args); }
	function __construct($aConfiguration=array())
	{
		xajaxControlContainer::xajaxControlContainer('button', $aConfiguration);

		$this->sClass = '%inline';
	}
}

class clsArea extends xajaxControl
{
	/** Alias PHP 4 (agregado por patch-pear-php8.php) */
	function clsArea(...$args) { return self::__construct(...$args); }
	function __construct($aConfiguration=array())
	{
		xajaxControl::xajaxControl('area', $aConfiguration);

		$this->sClass = '%block';
	}
}

class clsMap extends xajaxControlContainer
{
	/** Alias PHP 4 (agregado por patch-pear-php8.php) */
	function clsMap(...$args) { return self::__construct(...$args); }
	function __construct($aConfiguration=array())
	{
		xajaxControlContainer::xajaxControlContainer('map', $aConfiguration);

		$this->sClass = '%block';
	}
}
