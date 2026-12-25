<?php
/**
 * The home page (/). Every <x-block> is editable once you sign in
 * (/_lapis/login); the text here is only the default.
 */
?>
<x-layout>
    <section class="hero">
        <x-block name="title" tag="h1">Your Lapis site is ready</x-block>
        <x-block name="lead" tag="p" class="lead">Sign in and select this text to change it.</x-block>
    </section>

    <x-block name="body" type="richtext" class="prose">
        <p>To add another page, choose Pages → New page in the toolbar.</p>
        <p>To change the layout, edit the templates in <code>pages/</code> and shared components in <code>components/</code>. Put styles and scripts in <code>assets/</code>.</p>
    </x-block>
</x-layout>
