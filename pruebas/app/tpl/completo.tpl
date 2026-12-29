{* comentario
en dos lineas *}
{literal}function f(){ return {a:1}; }{/literal}
{assign var=x value=5}{$x+3}|{$x|string_format:"%05.2f"}|{$n|escape}|{$n|escape:"url"}|{"hola mundo"|capitalize}|{"o'brien 'x y' a\b"|capitalize}
{section name=s loop=$l}{$smarty.section.s.index}:{$l[s]}{if !$smarty.section.s.last},{/if}{/section}
{foreach from=$m key=k item=v name=f}{$k}={$v.nombre|default:"-"|truncate:6:".."}{if $smarty.foreach.f.first}!{/if};{foreachelse}nada{/foreach}
{foreach from=$vacio item=v}{$v}{foreachelse}nada{/foreach}
{strip}
  <b>
   {$fecha|date_format:"%d/%m/%Y %H:%M"}
  </b>
{/strip}
{capture name=c}cap{$x}{/capture}{$smarty.capture.c}{include file="parte.tpl" p="uno"}
{html_options options=$op selected=2}{html_radios name=r options=$op checked=1 separator="<br>"}{html_checkboxes name=k options=$op}
{html_select_date time=$fecha start_year=2019 end_year=2021 prefix=D}{html_table loop=$l cols=2}
{cycle values="a,b"}{cycle values="a,b"}{counter start=3}{counter}{math equation="a*b" a=2 b=4}{$o->saludo("ana")}{$o->p}
{if $x eq 5 and $x mod 2 neq 0 or not $x}si{elseif $x}no{/if}{$l|@count}{$n|replace:"n":"N"|regex_replace:"/a+/":"A"|cat:"."}{$t|nl2br}{$t|strip_tags}{$t|wordwrap:5:"-":true}{mailto address="a@b.c" encode="hex"}{$x|indent:2}{"a  b"|strip:"_"}{$t|count_words}{$t|count_characters}
{php}echo strtoupper('php');{/php}
