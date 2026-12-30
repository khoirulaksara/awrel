<?php

namespace Khoirulaksara\Awrel\Services;

use Filament\Actions\View\ActionsIconAlias;
use Filament\Notifications\View\NotificationsIconAlias;
use Filament\Support\Facades\FilamentIcon;
use Filament\Support\View\SupportIconAlias;
use Filament\Tables\View\TablesIconAlias;
use Filament\View\PanelsIconAlias;
use Illuminate\Support\HtmlString;

/**
 * Self-contained Phosphor Duotone SVG icon set for Filament v5 & Awrel.
 *
 * Replaces core Filament v5 UI chrome icons via FilamentIcon::register() using
 * official *IconAlias constants — zero external icon packages required.
 */
class PhosphorIcons
{
    /**
     * Phosphor Duotone SVG inner paths (viewBox="0 0 256 256").
     *
     * @var array<string, string>
     */
    private const PATHS = [
        'house' => '<path d="M216,115.54V208a8,8,0,0,1-8,8H160a8,8,0,0,1-8-8V160a8,8,0,0,0-8-8H112a8,8,0,0,0-8,8v48a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V115.54a8,8,0,0,1,2.62-5.92l80-75.54a8,8,0,0,1,10.77,0l80,75.54A8,8,0,0,1,216,115.54Z" opacity="0.2"/><path d="M218.83,103.77l-80-75.48a1.14,1.14,0,0,1-.11-.11,16,16,0,0,0-21.53,0l-.11.11L37.17,103.77A16,16,0,0,0,32,115.55V208a16,16,0,0,0,16,16H96a16,16,0,0,0,16-16V160h32v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V115.55A16,16,0,0,0,218.83,103.77ZM208,208H160V160a16,16,0,0,0-16-16H112a16,16,0,0,0-16,16v48H48V115.55l.11-.1L128,40l79.9,75.43.11.1Z"/>',
        'magnifying-glass' => '<path d="M192,112a80,80,0,1,1-80-80A80,80,0,0,1,192,112Z" opacity="0.2"/><path d="M229.66,218.34,179.6,168.28a88.21,88.21,0,1,0-11.32,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"/>',
        'bell' => '<path d="M208,192H48a8,8,0,0,1-6.88-12C47.71,168.6,56,139.81,56,104a72,72,0,0,1,144,0c0,35.82,8.3,64.6,14.9,76A8,8,0,0,1,208,192Z" opacity="0.2"/><path d="M221.8,175.94C216.25,166.38,208,139.33,208,104a80,80,0,1,0-160,0c0,35.34-8.26,62.38-13.81,71.94A16,16,0,0,0,48,200H88.81a40,40,0,0,0,78.38,0H208a16,16,0,0,0,13.8-24.06ZM128,216a24,24,0,0,1-22.62-16h45.24A24,24,0,0,1,128,216ZM48,184c7.7-13.24,16-43.92,16-80a64,64,0,1,1,128,0c0,36.05,8.28,66.73,16,80Z"/>',
        'user-circle' => '<path d="M224,128a95.76,95.76,0,0,1-31.8,71.37A72,72,0,0,0,128,160a40,40,0,1,0-40-40,40,40,0,0,0,40,40,72,72,0,0,0-64.2,39.37A96,96,0,1,1,224,128Z" opacity="0.2"/><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24ZM74.08,197.5a64,64,0,0,1,107.84,0,87.83,87.83,0,0,1-107.84,0ZM96,120a32,32,0,1,1,32,32A32,32,0,0,1,96,120Zm97.76,66.41a79.66,79.66,0,0,0-36.06-28.75,48,48,0,1,0-59.4,0,79.66,79.66,0,0,0-36.06,28.75,88,88,0,1,1,131.52,0Z"/>',
        'sign-out' => '<path d="M112,40H48a8,8,0,0,0-8,8V208a8,8,0,0,0,8,8h64Z" opacity="0.2"/><path d="M120,216a8,8,0,0,1-8,8H48a16,16,0,0,1-16-16V48A16,16,0,0,1,48,32h64a8,8,0,0,1,0,16H48V208h64A8,8,0,0,1,120,216Zm109.66-93.66-40-40a8,8,0,0,0-11.32,11.32L204.69,120H112a8,8,0,0,0,0,16h92.69l-26.35,26.34a8,8,0,0,0,11.32,11.32l40-40A8,8,0,0,0,229.66,122.34Z"/>',
        'sun' => '<path d="M184,128a56,56,0,1,1-56-56A56,56,0,0,1,184,128Z" opacity="0.2"/><path d="M120,40V16a8,8,0,0,1,16,0V40a8,8,0,0,1-16,0Zm72,88a64,64,0,1,1-64-64A64.07,64.07,0,0,1,192,128Zm-16,0a48,48,0,1,0-48,48A48.05,48.05,0,0,0,176,128ZM58.34,69.66A8,8,0,0,0,69.66,58.34l-16-16A8,8,0,0,0,42.34,53.66Zm0,116.68-16,16a8,8,0,0,0,11.32,11.32l16-16a8,8,0,0,0-11.32-11.32ZM192,72a8,8,0,0,0,5.66-2.34l16-16a8,8,0,0,0-11.32-11.32l-16,16A8,8,0,0,0,192,72Zm5.66,114.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32-11.32ZM48,128a8,8,0,0,0-8-8H16a8,8,0,0,0,0,16H40A8,8,0,0,0,48,128Zm80,80a8,8,0,0,0-8,8v24a8,8,0,0,0,16,0V216A8,8,0,0,0,128,208Zm112-88H216a8,8,0,0,0,0,16h24a8,8,0,0,0,0-16Z"/>',
        'moon' => '<path d="M216.71,152.62A96.08,96.08,0,0,1,103.38,39.29a96,96,0,1,0,113.33,113.33Z" opacity="0.2"/><path d="M233.54,142.23a8,8,0,0,0-8-2,88.08,88.08,0,0,1-109.8-109.8,8,8,0,0,0-10-10,104.84,104.84,0,0,0-52.91,37A104,104,0,0,0,136,224a103.09,103.09,0,0,0,62.52-20.88,104.84,104.84,0,0,0,37-52.91A8,8,0,0,0,233.54,142.23ZM188.9,190.34A88,88,0,0,1,65.66,67.11a89,89,0,0,1,31.4-26A106,106,0,0,0,96,56,104.11,104.11,0,0,0,200,160a106,106,0,0,0,14.92-1.06A89,89,0,0,1,188.9,190.34Z"/>',
        'desktop' => '<path d="M224,64V176a16,16,0,0,1-16,16H48a16,16,0,0,1-16-16V64A16,16,0,0,1,48,48H208A16,16,0,0,1,224,64Z" opacity="0.2"/><path d="M208,40H48A24,24,0,0,0,24,64V176a24,24,0,0,0,24,24h72v16H96a8,8,0,0,0,0,16h64a8,8,0,0,0,0-16H136V200h72a24,24,0,0,0,24-24V64A24,24,0,0,0,208,40Zm8,136a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V64a8,8,0,0,1,8-8H208a8,8,0,0,1,8,8Z"/>',
        'caret-down' => '<path d="M208,96l-80,80L48,96Z" opacity="0.2"/><path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"/>',
        'caret-up' => '<path d="M48,160l80-80,80,80Z" opacity="0.2"/><path d="M213.66,154.34a8,8,0,0,1-11.32,11.32L128,91.31,53.66,165.66a8,8,0,0,1-11.32-11.32l80-80a8,8,0,0,1,11.32,0Z"/>',
        'caret-left' => '<path d="M160,208,80,128l80-80Z" opacity="0.2"/><path d="M165.66,202.34a8,8,0,0,1-11.32,11.32l-80-80a8,8,0,0,1,0-11.32l80-80a8,8,0,0,1,11.32,11.32L91.31,128Z"/>',
        'caret-right' => '<path d="M96,48l80,80L96,208Z" opacity="0.2"/><path d="M181.66,133.66l-80,80a8,8,0,0,1-11.32-11.32L164.69,128,90.34,53.66a8,8,0,0,1,11.32-11.32l80,80A8,8,0,0,1,181.66,133.66Z"/>',
        'caret-double-left' => '<path d="M200,48V208L120,128Z" opacity="0.2"/><path d="M203.06,40.61a8,8,0,0,0-8.72,1.73L128,108.69V48a8,8,0,0,0-13.66-5.66l-80,80a8,8,0,0,0,0,11.32l80,80A8,8,0,0,0,128,208V147.31l66.34,66.35A8,8,0,0,0,208,208V48A8,8,0,0,0,203.06,40.61ZM112,188.69,51.31,128,112,67.31Zm80,0L131.31,128,192,67.31Z"/>',
        'caret-double-right' => '<path d="M56,208V48l80,80Z" opacity="0.2"/><path d="M221.66,122.34l-80-80A8,8,0,0,0,128,48v60.69L61.66,42.34A8,8,0,0,0,48,48V208a8,8,0,0,0,13.66,5.66L128,147.31V208a8,8,0,0,0,13.66,5.66l80-80A8,8,0,0,0,221.66,122.34ZM64,188.69V67.31L124.69,128Zm80,0V67.31L204.69,128Z"/>',
        'caret-up-down' => '<path d="M176,80H80l48-48Zm0,96H80l48,48Z" opacity="0.2"/><path d="M181.66,170.34a8,8,0,0,1,0,11.32l-48,48a8,8,0,0,1-11.32,0l-48-48a8,8,0,0,1,11.32-11.32L128,212.69l42.34-42.35A8,8,0,0,1,181.66,170.34Zm-96-84.68L128,43.31l42.34,42.35a8,8,0,0,0,11.32-11.32l-48-48a8,8,0,0,0-11.32,0l-48,48A8,8,0,0,0,85.66,85.66Z"/>',
        'list' => '<path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z"/>',
        'dots-three-vertical' => '<path d="M140,128a12,12,0,1,1-12-12A12,12,0,0,1,140,128ZM128,72a12,12,0,1,0-12-12A12,12,0,0,0,128,72Zm0,112a12,12,0,1,0,12,12A12,12,0,0,0,128,184Z"/>',
        'x' => '<path d="M205.66,194.34a8,8,0,0,1-11.32,11.32L128,139.31,61.66,205.66a8,8,0,0,1-11.32-11.32L116.69,128,50.34,61.66A8,8,0,0,1,61.66,50.34L128,116.69l66.34-66.35a8,8,0,0,1,11.32,11.32L139.31,128Z"/>',
        'sliders' => '<path d="M128,192a24,24,0,1,1-24-24A24,24,0,0,1,128,192ZM168,64a24,24,0,1,0,24,24A24,24,0,0,0,168,64Z" opacity="0.2"/><path d="M40,88H73a32,32,0,0,0,62,0h81a8,8,0,0,0,0-16H135a32,32,0,0,0-62,0H40a8,8,0,0,0,0,16Zm64-24A16,16,0,1,1,88,80,16,16,0,0,1,104,64ZM216,168H199a32,32,0,0,0-62,0H40a8,8,0,0,0,0,16h97a32,32,0,0,0,62,0h17a8,8,0,0,0,0-16Zm-48,24a16,16,0,1,1,16-16A16,16,0,0,1,168,192Z"/>',
        'clipboard' => '<path d="M200,40V216a8,8,0,0,1-8,8H64a8,8,0,0,1-8-8V40a8,8,0,0,1,8-8H96a32,32,0,0,0,64,0h32A8,8,0,0,1,200,40Z" opacity="0.2"/><path d="M200,32H163.74a47.92,47.92,0,0,0-71.48,0H56A16,16,0,0,0,40,48V216a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V48A16,16,0,0,0,200,32Zm-72,0a32,32,0,0,1,32,32H96A32,32,0,0,1,128,32Zm72,184H56V48H82.75A47.93,47.93,0,0,0,80,64v8a8,8,0,0,0,8,8h80a8,8,0,0,0,8-8V64a47.93,47.93,0,0,0-2.75-16H200Z"/>',
        'wrench' => '<path d="M226.76,69a64,64,0,0,1-90.88,80.93L71,214.84a24,24,0,0,1-33.94-33.94l64.91-64.91A64,64,0,0,1,182.9,25.11L152,56l24,24,24,24Z" opacity="0.2"/><path d="M226.76,69a8,8,0,0,0-12.84-2.88l-40.3,37.21-17.23-3.7-3.7-17.23,37.21-40.3A8,8,0,0,0,187,29.24,72,72,0,0,0,88.07,118.78L31.49,175.36a32,32,0,0,0,45.25,45.25l56.58-56.58A72,72,0,0,0,226.76,69ZM127.82,147.82a8,8,0,0,0-10.33.91l-52.07,52.08a16,16,0,0,1-22.63-22.63l52.08-52.07a8,8,0,0,0,.91-10.33,56,56,0,0,1,71.4-76.19l-29.8,32.28a8,8,0,0,0-1.95,7.08l6,28a8,8,0,0,0,6.15,6.15l28,6a8,8,0,0,0,7.08-1.95l32.28-29.8A56,56,0,0,1,127.82,147.82Z"/>',
        'terminal' => '<path d="M216,48V208H40V48Z" opacity="0.2"/><path d="M117.31,134l-72,64a8,8,0,1,1-10.63-12L100,128,34.69,70a8,8,0,1,1,10.63-12l72,64a8,8,0,0,1,0,12ZM216,184H120a8,8,0,0,0,0,16h96a8,8,0,0,0,0-16Z"/>',
        'shield-check' => '<path d="M216,56v56c0,52.72-25.52,84.67-46.93,102.19-23.06,18.86-46,25.27-41.07,25.27s-18-6.41-41.07-25.27C65.52,196.67,40,164.72,40,112V56a8,8,0,0,1,8-8H208A8,8,0,0,1,216,56Z" opacity="0.2"/><path d="M208,40H48A16,16,0,0,0,32,56v56c0,52.72,25.52,84.67,46.93,102.19,23.06,18.86,46,25.26,47,25.53a8,8,0,0,0,4.2,0c1-.27,23.91-6.67,47-25.53C198.48,196.67,224,164.72,224,112V56A16,16,0,0,0,208,40Zm0,72c0,37.07-13.66,67.16-40.6,89.42A129.3,129.3,0,0,1,128,223.62a128.25,128.25,0,0,1-38.92-21.81C61.82,179.51,48,149.3,48,112V56H208ZM82.34,141.66a8,8,0,0,1,11.32-11.32L112,148.68l50.34-50.34a8,8,0,0,1,11.32,11.32l-56,56a8,8,0,0,1-11.32,0Z"/>',
        'funnel' => '<path d="M216,40H40L104,112v88l48-32V112Z" opacity="0.2"/><path d="M227.81,66.76l-.08.09L160,139.17v55.49A16,16,0,0,1,152.87,208l-32,21.34A16,16,0,0,1,96,216V139.17L28.27,66.85l-.08-.09A16,16,0,0,1,40,40H216a16,16,0,0,1,11.84,26.76ZM40,56l67.72,72.32a16,16,0,0,1,4.28,10.94V216l32-21.34V139.26a16,16,0,0,1,4.28-10.94L216,56Z"/>',
        'columns' => '<path d="M112,48V208a8,8,0,0,1-8,8H64a8,8,0,0,1-8-8V48a8,8,0,0,1,8-8h40A8,8,0,0,1,112,48Zm80-8H152a8,8,0,0,0-8,8V208a8,8,0,0,0,8,8h40a8,8,0,0,0,8-8V48A8,8,0,0,0,192,40Z" opacity="0.2"/><path d="M104,32H64A16,16,0,0,0,48,48V208a16,16,0,0,0,16,16h40a16,16,0,0,0,16-16V48A16,16,0,0,0,104,32Zm0,176H64V48h40ZM192,32H152a16,16,0,0,0-16,16V208a16,16,0,0,0,16,16h40a16,16,0,0,0,16-16V48A16,16,0,0,0,192,32Zm0,176H152V48h40Z"/>',
        'pencil' => '<path d="M192,120,136,64l26.34-26.34a8,8,0,0,1,11.32,0l44.68,44.68a8,8,0,0,1,0,11.32Z" opacity="0.2"/><path d="M227.31,73.37,182.63,28.68a16,16,0,0,0-22.63,0L36.69,152A15.86,15.86,0,0,0,32,163.31V208a16,16,0,0,0,16,16H92.69A15.86,15.86,0,0,0,104,219.31L227.31,96a16,16,0,0,0,0-22.63ZM92.69,208H48V163.31l88-88L180.69,120ZM192,108.68,147.31,64l24-24L216,84.68Z"/>',
        'trash' => '<path d="M200,56V208a8,8,0,0,1-8,8H64a8,8,0,0,1-8-8V56Z" opacity="0.2"/><path d="M216,48H176V40a24,24,0,0,0-24-24H104A24,24,0,0,0,80,40v8H40a8,8,0,0,0,0,16h8V208a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16V64h8a8,8,0,0,0,0-16ZM96,40a8,8,0,0,1,8-8h48a8,8,0,0,1,8,8v8H96Zm96,168H64V64H192ZM112,104v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Zm48,0v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Z"/>',
        'eye' => '<path d="M128,56C48,56,16,128,16,128s32,72,112,72,112-72,112-72S208,56,128,56Zm0,112a40,40,0,1,1,40-40A40,40,0,0,1,128,168Z" opacity="0.2"/><path d="M247.31,124.76c-.35-.79-8.82-19.58-27.65-38.41C194.57,61.26,162.88,48,128,48S61.43,61.26,36.34,86.35C17.51,105.18,9,124,8.69,124.76a8,8,0,0,0,0,6.5c.35.79,8.82,19.57,27.65,38.4C61.43,194.74,93.12,208,128,208s66.57-13.26,91.66-38.34c18.83-18.83,27.3-37.61,27.65-38.4A8,8,0,0,0,247.31,124.76ZM128,192c-30.78,0-57.67-11.19-79.93-33.25A133.47,133.47,0,0,1,25,128,133.33,133.33,0,0,1,48.07,97.25C70.33,75.19,97.22,64,128,64s57.67,11.19,79.93,33.25A133.46,133.46,0,0,1,231.05,128C223.84,141.46,192.43,192,128,192Zm0-112a48,48,0,1,0,48,48A48.05,48.05,0,0,0,128,80Zm0,80a32,32,0,1,1,32-32A32,32,0,0,1,128,160Z"/>',
        'plus' => '<path d="M224,128a8,8,0,0,1-8,8H136v80a8,8,0,0,1-16,0V136H40a8,8,0,0,1,0-16h80V40a8,8,0,0,1,16,0v80h80A8,8,0,0,1,224,128Z"/>',
        'copy' => '<path d="M216,40V168H168V88H88V40Z" opacity="0.2"/><path d="M216,32H88a8,8,0,0,0-8,8V80H40a8,8,0,0,0-8,8V216a8,8,0,0,0,8,8H168a8,8,0,0,0,8-8V176h40a8,8,0,0,0,8-8V40A8,8,0,0,0,216,32ZM160,208H48V96H160Zm48-48H176V88a8,8,0,0,0-8-8H96V48H208Z"/>',
        'arrow-counter-clockwise' => '<path d="M224,128a96,96,0,1,1-96-96A96,96,0,0,1,224,128Z" opacity="0.2"/><path d="M224,128a96,96,0,0,1-94.71,96H128A95.38,95.38,0,0,1,62.1,197.8a8,8,0,0,1,11-11.63A80,80,0,1,0,71.43,71.39a3.07,3.07,0,0,1-.26.25L44.59,96H72a8,8,0,0,1,0,16H24a8,8,0,0,1-8-8V56a8,8,0,0,1,16,0V85.8L60.25,60A96,96,0,0,1,224,128Z"/>',
        'check-circle' => '<path d="M224,128a96,96,0,1,1-96-96A96,96,0,0,1,224,128Z" opacity="0.2"/><path d="M173.66,98.34a8,8,0,0,1,0,11.32l-56,56a8,8,0,0,1-11.32,0l-24-24a8,8,0,0,1,11.32-11.32L112,148.69l50.34-50.35A8,8,0,0,1,173.66,98.34ZM232,128A104,104,0,1,1,128,24,104.11,104.11,0,0,1,232,128Zm-16,0a88,88,0,1,0-88,88A88.1,88.1,0,0,0,216,128Z"/>',
        'x-circle' => '<path d="M224,128a96,96,0,1,1-96-96A96,96,0,0,1,224,128Z" opacity="0.2"/><path d="M165.66,101.66,139.31,128l26.35,26.34a8,8,0,0,1-11.32,11.32L128,139.31l-26.34,26.35a8,8,0,0,1-11.32-11.32L116.69,128,90.34,101.66a8,8,0,0,1,11.32-11.32L128,116.69l26.34-26.35a8,8,0,0,1,11.32,11.32ZM232,128A104,104,0,1,1,128,24,104.11,104.11,0,0,1,232,128Zm-16,0a88,88,0,1,0-88,88A88.1,88.1,0,0,0,216,128Z"/>',
        'warning-circle' => '<path d="M224,128a96,96,0,1,1-96-96A96,96,0,0,1,224,128Z" opacity="0.2"/><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm-8-80V80a8,8,0,0,1,16,0v56a8,8,0,0,1-16,0Zm20,36a12,12,0,1,1-12-12A12,12,0,0,1,140,172Z"/>',
        'info' => '<path d="M224,128a96,96,0,1,1-96-96A96,96,0,0,1,224,128Z" opacity="0.2"/><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm16-40a8,8,0,0,1-8,8,16,16,0,0,1-16-16V128a8,8,0,0,1,0-16,16,16,0,0,1,16,16v40A8,8,0,0,1,144,176ZM112,84a12,12,0,1,1,12,12A12,12,0,0,1,112,84Z"/>',
        'tray' => '<path d="M216,160v48a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V160H76.69a8,8,0,0,1,5.65,2.34l19.32,19.32a8,8,0,0,0,5.65,2.34h41.38a8,8,0,0,0,5.65-2.34l19.32-19.32a8,8,0,0,1,5.65-2.34Z" opacity="0.2"/><path d="M208,32H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32Zm0,16V152H179.31a15.86,15.86,0,0,0-11.31,4.69L148.69,176H107.31L88,156.69A15.86,15.86,0,0,0,76.69,152H48V48Zm0,160H48V168H76.69L96,187.31A15.86,15.86,0,0,0,107.31,192h41.38A15.86,15.86,0,0,0,160,187.31L179.31,168H208v40Z"/>',
        'arrow-up-right' => '<path d="M200,64V168a8,8,0,0,1-16,0V83.31L69.66,197.66a8,8,0,0,1-11.32-11.32L172.69,72H88a8,8,0,0,1,0-16H192A8,8,0,0,1,200,64Z"/>',
        'clock' => '<path d="M224,128a96,96,0,1,1-96-96A96,96,0,0,1,224,128Z" opacity="0.2"/><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm64-88a8,8,0,0,1-8,8H128a8,8,0,0,1-8-8V72a8,8,0,0,1,16,0v48h48A8,8,0,0,1,192,128Z"/>',
        'command' => '<path d="M180,48a28,28,0,0,0-28,28v28h28a28,28,0,0,0,0-56Zm-76,56V76a28,28,0,1,0-28,28Zm76,48H152v28a28,28,0,1,0,28-28ZM76,152a28,28,0,1,0,28,28V152Z" opacity="0.2"/><path d="M180,144H160V112h20a36,36,0,1,0-36-36V96H112V76a36,36,0,1,0-36,36H96v32H76a36,36,0,1,0,36,36V160h32v20a36,36,0,1,0,36-36ZM160,76a20,20,0,1,1,20,20H160ZM56,76a20,20,0,0,1,40,0V96H76A20,20,0,0,1,56,76ZM96,180a20,20,0,1,1-20-20H96Zm16-68h32v32H112Zm68,88a20,20,0,0,1-20-20V160h20a20,20,0,0,1,0,40Z"/>',
        'credit-card' => '<path d="M224,96v96a8,8,0,0,1-8,8H40a8,8,0,0,1-8-8V96Z" opacity="0.2"/><path d="M224,48H32A16,16,0,0,0,16,64V192a16,16,0,0,0,16,16H224a16,16,0,0,0,16-16V64A16,16,0,0,0,224,48Zm0,16V88H32V64Zm0,128H32V104H224v88Zm-16-24a8,8,0,0,1-8,8H168a8,8,0,0,1,0-16h32A8,8,0,0,1,208,168Zm-64,0a8,8,0,0,1-8,8H120a8,8,0,0,1,0-16h16A8,8,0,0,1,144,168Z"/>',
    ];

    public static function svg(string $name, string $class = 'fi-icon'): HtmlString
    {
        $inner = self::PATHS[$name] ?? self::PATHS['command'];
        $safeClass = e($class);

        return new HtmlString(
            "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 256 256\" fill=\"currentColor\" class=\"{$safeClass}\" aria-hidden=\"true\">{$inner}</svg>"
        );
    }

    /**
     * Register Phosphor Duotone icon overrides for Filament v5 panels, tables,
     * actions, notifications, modals, breadcrumbs, and pagination.
     */
    public static function register(): void
    {
        FilamentIcon::register([
            // Panels
            PanelsIconAlias::GLOBAL_SEARCH_FIELD => static::svg('magnifying-glass', 'fi-icon fi-size-md'),
            PanelsIconAlias::PAGES_DASHBOARD_NAVIGATION_ITEM => static::svg('house', 'fi-icon fi-size-lg'),
            PanelsIconAlias::SIDEBAR_COLLAPSE_BUTTON => static::svg('caret-left', 'fi-icon fi-size-lg'),
            PanelsIconAlias::SIDEBAR_COLLAPSE_BUTTON_RTL => static::svg('caret-right', 'fi-icon fi-size-lg'),
            PanelsIconAlias::SIDEBAR_EXPAND_BUTTON => static::svg('caret-right', 'fi-icon fi-size-lg'),
            PanelsIconAlias::SIDEBAR_EXPAND_BUTTON_RTL => static::svg('caret-left', 'fi-icon fi-size-lg'),
            PanelsIconAlias::SIDEBAR_GROUP_COLLAPSE_BUTTON => static::svg('caret-down', 'fi-icon fi-size-md'),
            PanelsIconAlias::TOPBAR_OPEN_SIDEBAR_BUTTON => static::svg('list', 'fi-icon fi-size-lg'),
            PanelsIconAlias::TOPBAR_CLOSE_SIDEBAR_BUTTON => static::svg('x', 'fi-icon fi-size-lg'),
            PanelsIconAlias::TOPBAR_OPEN_DATABASE_NOTIFICATIONS_BUTTON => static::svg('bell', 'fi-icon fi-size-lg'),
            PanelsIconAlias::SIDEBAR_OPEN_DATABASE_NOTIFICATIONS_BUTTON => static::svg('bell', 'fi-icon fi-size-lg'),
            PanelsIconAlias::THEME_SWITCHER_LIGHT_BUTTON => static::svg('sun', 'fi-icon fi-size-md'),
            PanelsIconAlias::THEME_SWITCHER_DARK_BUTTON => static::svg('moon', 'fi-icon fi-size-md'),
            PanelsIconAlias::THEME_SWITCHER_SYSTEM_BUTTON => static::svg('desktop', 'fi-icon fi-size-md'),
            PanelsIconAlias::USER_MENU_PROFILE_ITEM => static::svg('user-circle', 'fi-icon fi-size-md'),
            PanelsIconAlias::USER_MENU_LOGOUT_BUTTON => static::svg('sign-out', 'fi-icon fi-size-md'),
            PanelsIconAlias::TENANT_MENU_PROFILE_BUTTON => static::svg('sliders', 'fi-icon fi-size-md'),
            PanelsIconAlias::TENANT_MENU_BILLING_BUTTON => static::svg('credit-card', 'fi-icon fi-size-md'),
            PanelsIconAlias::TENANT_MENU_REGISTRATION_BUTTON => static::svg('plus', 'fi-icon fi-size-md'),

            // Tables
            TablesIconAlias::SEARCH_FIELD => static::svg('magnifying-glass', 'fi-icon fi-size-md'),
            TablesIconAlias::ACTIONS_FILTER => static::svg('funnel', 'fi-icon fi-size-md'),
            TablesIconAlias::ACTIONS_COLUMN_MANAGER => static::svg('columns', 'fi-icon fi-size-md'),
            TablesIconAlias::ACTIONS_GROUP => static::svg('dots-three-vertical', 'fi-icon fi-size-md'),
            TablesIconAlias::ACTIONS_OPEN_BULK_ACTIONS => static::svg('dots-three-vertical', 'fi-icon fi-size-md'),
            TablesIconAlias::HEADER_CELL_SORT_BUTTON => static::svg('caret-up-down', 'fi-icon fi-size-sm'),
            TablesIconAlias::HEADER_CELL_SORT_ASC_BUTTON => static::svg('caret-up', 'fi-icon fi-size-sm'),
            TablesIconAlias::HEADER_CELL_SORT_DESC_BUTTON => static::svg('caret-down', 'fi-icon fi-size-sm'),
            TablesIconAlias::COLUMNS_ICON_COLUMN_TRUE => static::svg('check-circle', 'fi-icon fi-size-md'),
            TablesIconAlias::COLUMNS_ICON_COLUMN_FALSE => static::svg('x-circle', 'fi-icon fi-size-md'),
            TablesIconAlias::EMPTY_STATE => static::svg('tray', 'fi-icon fi-size-lg'),
            TablesIconAlias::FILTERS_REMOVE_ALL_BUTTON => static::svg('x', 'fi-icon fi-size-sm'),

            // Actions
            ActionsIconAlias::ACTION_GROUP => static::svg('dots-three-vertical', 'fi-icon fi-size-md'),
            ActionsIconAlias::CREATE_ACTION_GROUPED => static::svg('plus', 'fi-icon fi-size-md'),
            ActionsIconAlias::EDIT_ACTION => static::svg('pencil', 'fi-icon fi-size-md'),
            ActionsIconAlias::EDIT_ACTION_GROUPED => static::svg('pencil', 'fi-icon fi-size-md'),
            ActionsIconAlias::VIEW_ACTION => static::svg('eye', 'fi-icon fi-size-md'),
            ActionsIconAlias::VIEW_ACTION_GROUPED => static::svg('eye', 'fi-icon fi-size-md'),
            ActionsIconAlias::DELETE_ACTION => static::svg('trash', 'fi-icon fi-size-md'),
            ActionsIconAlias::DELETE_ACTION_GROUPED => static::svg('trash', 'fi-icon fi-size-md'),
            ActionsIconAlias::DELETE_ACTION_MODAL => static::svg('trash', 'fi-icon fi-size-lg'),
            ActionsIconAlias::REPLICATE_ACTION => static::svg('copy', 'fi-icon fi-size-md'),
            ActionsIconAlias::REPLICATE_ACTION_GROUPED => static::svg('copy', 'fi-icon fi-size-md'),
            ActionsIconAlias::RESTORE_ACTION => static::svg('arrow-counter-clockwise', 'fi-icon fi-size-md'),
            ActionsIconAlias::RESTORE_ACTION_GROUPED => static::svg('arrow-counter-clockwise', 'fi-icon fi-size-md'),
            ActionsIconAlias::MODAL_CONFIRMATION => static::svg('warning-circle', 'fi-icon fi-size-lg'),

            // Notifications (only template-rendered chrome; status icons are serialized into session/DB by Filament Notification)
            NotificationsIconAlias::NOTIFICATION_CLOSE_BUTTON => static::svg('x', 'fi-icon fi-size-md'),
            NotificationsIconAlias::DATABASE_MODAL_EMPTY_STATE => static::svg('tray', 'fi-icon fi-size-lg'),

            // Support (Breadcrumbs, Pagination, Sections, Modals, Badges)
            SupportIconAlias::BREADCRUMBS_SEPARATOR => static::svg('caret-right', 'fi-icon fi-size-sm'),
            SupportIconAlias::BREADCRUMBS_SEPARATOR_RTL => static::svg('caret-left', 'fi-icon fi-size-sm'),
            SupportIconAlias::MODAL_CLOSE_BUTTON => static::svg('x', 'fi-icon fi-size-lg'),
            SupportIconAlias::BADGE_DELETE_BUTTON => static::svg('x', 'fi-icon fi-size-xs'),
            SupportIconAlias::SECTION_COLLAPSE_BUTTON => static::svg('caret-down', 'fi-icon fi-size-md'),
            SupportIconAlias::PAGINATION_FIRST_BUTTON => static::svg('caret-double-left', 'fi-icon fi-size-md'),
            SupportIconAlias::PAGINATION_FIRST_BUTTON_RTL => static::svg('caret-double-right', 'fi-icon fi-size-md'),
            SupportIconAlias::PAGINATION_LAST_BUTTON => static::svg('caret-double-right', 'fi-icon fi-size-md'),
            SupportIconAlias::PAGINATION_LAST_BUTTON_RTL => static::svg('caret-double-left', 'fi-icon fi-size-md'),
            SupportIconAlias::PAGINATION_NEXT_BUTTON => static::svg('caret-right', 'fi-icon fi-size-md'),
            SupportIconAlias::PAGINATION_NEXT_BUTTON_RTL => static::svg('caret-left', 'fi-icon fi-size-md'),
            SupportIconAlias::PAGINATION_PREVIOUS_BUTTON => static::svg('caret-left', 'fi-icon fi-size-md'),
            SupportIconAlias::PAGINATION_PREVIOUS_BUTTON_RTL => static::svg('caret-right', 'fi-icon fi-size-md'),
        ]);
    }
}
