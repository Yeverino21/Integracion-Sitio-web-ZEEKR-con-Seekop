@extends('layouts.master')
@section('title', 'ZEEKR 7X – Lujo, Innovación y Desempeño 100% Eléctrico')
@section('description','Conoce la ZEEKR 7X: SUV eléctrica premium con diseño innovador, tecnología avanzada y autonomía superior. Agenda tu prueba de manejo hoy mismo.')
@section('keywords','Zeekr 7X,SUV eléctrica premium,autos eléctricos Zeekr México,Zeekr 7X autonomía,Zeekr 7X diseño interior,SUV eléctrica de lujo,Zeekr 7X precio México,Zeekr 7X prueba de manejo,Zeekr Interlomas concesionaria,coches eléctricos precios,zeekr x,carro electrico,coches electricos,cargadores para vehiculos electricos,coches 100 electricos,vehiculos electricos')
@section('url-canocical', url()->full())

@section('og_title', 'ZEEKR 7X – Lujo, Innovación y Desempeño 100% Eléctrico')
@section('og_description', 'Conoce la ZEEKR 7X: SUV eléctrica premium con diseño innovador, tecnología avanzada y autonomía superior. Agenda tu prueba de manejo hoy mismo.')

@section('twitter_title', 'ZEEKR 7X – Lujo, Innovación y Desempeño 100% Eléctrico')
@section('twitter_description', 'Conoce la ZEEKR 7X: SUV eléctrica premium con diseño innovador, tecnología avanzada y autonomía superior. Agenda tu prueba de manejo hoy mismo.')


@section('styles')
    <style>
        @font-face {
            font-family: ZeekrHeadline;
            src: url("fonts/ZeekrHeadline-Regular.ttf");
        }

        @font-face {
            font-family: ZeekrText;
            src: url("fonts/ZeekrText-Regular.ttf");
        }

        @font-face {
            font-family: ZeekrTextMedium;
            src: url("fonts/ZeekrText-Medium.ttf");
        }

        @font-face {
            font-family: 'Noto Sans Arabic';
            font-weight: 400;
            src: url("fonts/NotoSansArabic-Regular.ttf");
        }

        @font-face {
            font-family: 'Noto Sans Arabic';
            font-weight: 500;
            src: url("fonts/NotoSansArabic-Medium.ttf");
        }

        @font-face {
            font-family: 'Noto Sans Arabic';
            font-weight: 700;
            src: url("fonts/NotoSansArabic-Bold.ttf");
        }

        @font-face {
            font-family: 'Noto Sans Hebrew';
            font-weight: 400;
            src: url("fonts/NotoSansHebrew-Regular.ttf");
        }

        @font-face {
            font-family: 'Noto Sans Hebrew';
            font-weight: 500;
            src: url("fonts/NotoSansHebrew-Medium.ttf");
        }

        @font-face {
            font-family: 'Noto Sans Hebrew';
            font-weight: 700;
            src: url("fonts/NotoSansHebrew-Bold.ttf");
        }

        @font-face {
            font-family: 'Sukhumvit Set';
            font-weight: 400;
            src: url("fonts/SukhumvitSet-Text.ttf");
        }

        @font-face {
            font-family: 'Sukhumvit Set';
            font-weight: 500;
            src: url("fonts/SukhumvitSet-Medium.ttf");
        }

        @font-face {
            font-family: 'Sukhumvit Set';
            font-weight: 700;
            src: url("fonts/SukhumvitSet-SemiBold.ttf");
        }
    </style>
    <style>/*!
 * 
 * @zeekr-f2e/bravo-vue v3.3.46
 *
 * Copyright 2024-present, bravo-vue.
 * All rights reserved.
 *
 *//*!****************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/style/index.less ***!
  \****************************************************************************************************************************************************************************************************************************************************/[class*=zk-] input::-ms-clear,[class*=zk-] input::-ms-reveal,[class*=zk-]::-ms-clear,[class^=zk-] input::-ms-clear,[class^=zk-] input::-ms-reveal,[class^=zk-]::-ms-clear{display:none}[class*=zk-] input:-webkit-autofill,[class*=zk-] input:-webkit-autofill:focus,[class*=zk-] input:-webkit-autofill:hover,[class^=zk-] input:-webkit-autofill,[class^=zk-] input:-webkit-autofill:focus,[class^=zk-] input:-webkit-autofill:hover{-webkit-box-shadow:inset 0 0 0 1000px #fff;-webkit-transition:background-color 5000s ease-in-out 0s;transition:background-color 5000s ease-in-out 0s}.zk-fade-appear.zk-fade-appear-active,.zk-fade-enter.zk-fade-enter-active{animation-name:antFadeIn;animation-play-state:running}.zk-fade-leave.zk-fade-leave-active{animation-name:antFadeOut;animation-play-state:running;pointer-events:none}.fade-appear.fade-appear-active,.fade-enter.fade-enter-active{animation-name:antFadeIn;animation-play-state:running}.fade-leave.fade-leave-active{animation-name:antFadeOut;animation-play-state:running;pointer-events:none}@keyframes antFadeIn{0%{opacity:0}to{opacity:1}}@keyframes antFadeOut{0%{opacity:1}to{opacity:0}}.zk-move-up-appear.zk-move-up-appear-active,.zk-move-up-enter.zk-move-up-enter-active{animation-name:antMoveUpIn;animation-play-state:running}.zk-move-up-leave.zk-move-up-leave-active{animation-name:antMoveUpOut;animation-play-state:running;pointer-events:none}.move-up-appear.move-up-appear-active,.move-up-enter.move-up-enter-active{animation-name:antMoveUpIn;animation-play-state:running}.move-up-leave.move-up-leave-active{animation-name:antMoveUpOut;animation-play-state:running;pointer-events:none}.zk-move-down-appear.zk-move-down-appear-active,.zk-move-down-enter.zk-move-down-enter-active{animation-name:antMoveDownIn;animation-play-state:running}.zk-move-down-leave.zk-move-down-leave-active{animation-name:antMoveDownOut;animation-play-state:running;pointer-events:none}.move-down-appear.move-down-appear-active,.move-down-enter.move-down-enter-active{animation-name:antMoveDownIn;animation-play-state:running}.move-down-leave.move-down-leave-active{animation-name:antMoveDownOut;animation-play-state:running;pointer-events:none}.zk-move-left-appear.zk-move-left-appear-active,.zk-move-left-enter.zk-move-left-enter-active{animation-name:antMoveLeftIn;animation-play-state:running}.zk-move-left-leave.zk-move-left-leave-active{animation-name:antMoveLeftOut;animation-play-state:running;pointer-events:none}.move-left-appear.move-left-appear-active,.move-left-enter.move-left-enter-active{animation-name:antMoveLeftIn;animation-play-state:running}.move-left-leave.move-left-leave-active{animation-name:antMoveLeftOut;animation-play-state:running;pointer-events:none}.zk-move-right-appear.zk-move-right-appear-active,.zk-move-right-enter.zk-move-right-enter-active{animation-name:antMoveRightIn;animation-play-state:running}.zk-move-right-leave.zk-move-right-leave-active{animation-name:antMoveRightOut;animation-play-state:running;pointer-events:none}.move-right-appear.move-right-appear-active,.move-right-enter.move-right-enter-active{animation-name:antMoveRightIn;animation-play-state:running}.move-right-leave.move-right-leave-active{animation-name:antMoveRightOut;animation-play-state:running;pointer-events:none}@keyframes antMoveDownIn{0%{opacity:0;transform:translateY(100%);transform-origin:0 0}to{opacity:1;transform:translateY(0);transform-origin:0 0}}@keyframes antMoveDownOut{0%{opacity:1;transform:translateY(0);transform-origin:0 0}to{opacity:0;transform:translateY(100%);transform-origin:0 0}}@keyframes antMoveLeftIn{0%{opacity:0;transform:translateX(-100%);transform-origin:0 0}to{opacity:1;transform:translateX(0);transform-origin:0 0}}@keyframes antMoveLeftOut{0%{opacity:1;transform:translateX(0);transform-origin:0 0}to{opacity:0;transform:translateX(-100%);transform-origin:0 0}}@keyframes antMoveRightIn{0%{opacity:0;transform:translateX(100%);transform-origin:0 0}to{opacity:1;transform:translateX(0);transform-origin:0 0}}@keyframes antMoveRightOut{0%{opacity:1;transform:translateX(0);transform-origin:0 0}to{opacity:0;transform:translateX(100%);transform-origin:0 0}}@keyframes antMoveUpIn{0%{opacity:0;transform:translateY(-100%);transform-origin:0 0}to{opacity:1;transform:translateY(0);transform-origin:0 0}}@keyframes antMoveUpOut{0%{opacity:1;transform:translateY(0);transform-origin:0 0}to{opacity:0;transform:translateY(-100%);transform-origin:0 0}}@keyframes loadingCircle{to{transform:rotate(1turn)}}html{--antd-wave-shadow-color:var(--zk-primary-color);--scroll-bar:0}@keyframes waveEffect{to{box-shadow:0 0 0 var(--zk-primary-color);box-shadow:0 0 0 6px var(--antd-wave-shadow-color)}}@keyframes fadeEffect{to{opacity:0}}.slide-up-appear.slide-up-appear-active,.slide-up-enter.slide-up-enter-active{animation-name:antSlideUpIn;animation-play-state:running}.slide-up-leave.slide-up-leave-active{animation-name:antSlideUpOut;animation-play-state:running;pointer-events:none}.slide-down-appear.slide-down-appear-active,.slide-down-enter.slide-down-enter-active{animation-name:antSlideDownIn;animation-play-state:running}.slide-down-leave.slide-down-leave-active{animation-name:antSlideDownOut;animation-play-state:running;pointer-events:none}.slide-left-appear.slide-left-appear-active,.slide-left-enter.slide-left-enter-active{animation-name:antSlideLeftIn;animation-play-state:running}.slide-left-leave.slide-left-leave-active{animation-name:antSlideLeftOut;animation-play-state:running;pointer-events:none}.slide-right-appear.slide-right-appear-active,.slide-right-enter.slide-right-enter-active{animation-name:antSlideRightIn;animation-play-state:running}.slide-right-leave.slide-right-leave-active{animation-name:antSlideRightOut;animation-play-state:running;pointer-events:none}.zk-slide-up-appear.zk-slide-up-appear-active,.zk-slide-up-enter.zk-slide-up-enter-active{animation-name:antSlideUpIn;animation-play-state:running}.zk-slide-up-leave.zk-slide-up-leave-active{animation-name:antSlideUpOut;animation-play-state:running;pointer-events:none}.zk-slide-down-appear.zk-slide-down-appear-active,.zk-slide-down-enter.zk-slide-down-enter-active{animation-name:antSlideDownIn;animation-play-state:running}.zk-slide-down-leave.zk-slide-down-leave-active{animation-name:antSlideDownOut;animation-play-state:running;pointer-events:none}.zk-slide-left-appear.zk-slide-left-appear-active,.zk-slide-left-enter.zk-slide-left-enter-active{animation-name:antSlideLeftIn;animation-play-state:running}.zk-slide-left-leave.zk-slide-left-leave-active{animation-name:antSlideLeftOut;animation-play-state:running;pointer-events:none}.zk-slide-right-appear.zk-slide-right-appear-active,.zk-slide-right-enter.zk-slide-right-enter-active{animation-name:antSlideRightIn;animation-play-state:running}.zk-slide-right-leave.zk-slide-right-leave-active{animation-name:antSlideRightOut;animation-play-state:running;pointer-events:none}@keyframes antSlideUpIn{0%{opacity:0;transform:scaleY(.8);transform-origin:0 0}to{opacity:1;transform:scaleY(1);transform-origin:0 0}}@keyframes antSlideUpOut{0%{opacity:1;transform:scaleY(1);transform-origin:0 0}to{opacity:0;transform:scaleY(.8);transform-origin:0 0}}@keyframes antSlideDownIn{0%{opacity:0;transform:scaleY(.8);transform-origin:100% 100%}to{opacity:1;transform:scaleY(1);transform-origin:100% 100%}}@keyframes antSlideDownOut{0%{opacity:1;transform:scaleY(1);transform-origin:100% 100%}to{opacity:0;transform:scaleY(.8);transform-origin:100% 100%}}@keyframes antSlideLeftIn{0%{opacity:0;transform:scaleX(.8);transform-origin:0 0}to{opacity:1;transform:scaleX(1);transform-origin:0 0}}@keyframes antSlideLeftOut{0%{opacity:1;transform:scaleX(1);transform-origin:0 0}to{opacity:0;transform:scaleX(.8);transform-origin:0 0}}@keyframes antSlideRightIn{0%{opacity:0;transform:scaleX(.8);transform-origin:100% 0}to{opacity:1;transform:scaleX(1);transform-origin:100% 0}}@keyframes antSlideRightOut{0%{opacity:1;transform:scaleX(1);transform-origin:100% 0}to{opacity:0;transform:scaleX(.8);transform-origin:100% 0}}.zk-zoom-appear.zk-zoom-appear-active,.zk-zoom-enter.zk-zoom-enter-active{animation-name:antZoomIn;animation-play-state:running}.zk-zoom-leave.zk-zoom-leave-active{animation-name:antZoomOut;animation-play-state:running;pointer-events:none}.zoom-appear.zoom-appear-active,.zoom-enter.zoom-enter-active{animation-name:antZoomIn;animation-play-state:running}.zoom-leave.zoom-leave-active{animation-name:antZoomOut;animation-play-state:running;pointer-events:none}.zk-zoom-big-appear.zk-zoom-big-appear-active,.zk-zoom-big-enter.zk-zoom-big-enter-active{animation-name:antZoomBigIn;animation-play-state:running}.zk-zoom-big-leave.zk-zoom-big-leave-active{animation-name:antZoomBigOut;animation-play-state:running;pointer-events:none}.zoom-big-appear.zoom-big-appear-active,.zoom-big-enter.zoom-big-enter-active{animation-name:antZoomBigIn;animation-play-state:running}.zoom-big-leave.zoom-big-leave-active{animation-name:antZoomBigOut;animation-play-state:running;pointer-events:none}.zk-zoom-big-fast-appear.zk-zoom-big-fast-appear-active,.zk-zoom-big-fast-enter.zk-zoom-big-fast-enter-active{animation-name:antZoomBigIn;animation-play-state:running}.zk-zoom-big-fast-leave.zk-zoom-big-fast-leave-active{animation-name:antZoomBigOut;animation-play-state:running;pointer-events:none}.zoom-big-fast-appear.zoom-big-fast-appear-active,.zoom-big-fast-enter.zoom-big-fast-enter-active{animation-name:antZoomBigIn;animation-play-state:running}.zoom-big-fast-leave.zoom-big-fast-leave-active{animation-name:antZoomBigOut;animation-play-state:running;pointer-events:none}.zk-zoom-up-appear.zk-zoom-up-appear-active,.zk-zoom-up-enter.zk-zoom-up-enter-active{animation-name:antZoomUpIn;animation-play-state:running}.zk-zoom-up-leave.zk-zoom-up-leave-active{animation-name:antZoomUpOut;animation-play-state:running;pointer-events:none}.zoom-up-appear.zoom-up-appear-active,.zoom-up-enter.zoom-up-enter-active{animation-name:antZoomUpIn;animation-play-state:running}.zoom-up-leave.zoom-up-leave-active{animation-name:antZoomUpOut;animation-play-state:running;pointer-events:none}.zk-zoom-down-appear.zk-zoom-down-appear-active,.zk-zoom-down-enter.zk-zoom-down-enter-active{animation-name:antZoomDownIn;animation-play-state:running}.zk-zoom-down-leave.zk-zoom-down-leave-active{animation-name:antZoomDownOut;animation-play-state:running;pointer-events:none}.zoom-down-appear.zoom-down-appear-active,.zoom-down-enter.zoom-down-enter-active{animation-name:antZoomDownIn;animation-play-state:running}.zoom-down-leave.zoom-down-leave-active{animation-name:antZoomDownOut;animation-play-state:running;pointer-events:none}.zk-zoom-left-appear.zk-zoom-left-appear-active,.zk-zoom-left-enter.zk-zoom-left-enter-active{animation-name:antZoomLeftIn;animation-play-state:running}.zk-zoom-left-leave.zk-zoom-left-leave-active{animation-name:antZoomLeftOut;animation-play-state:running;pointer-events:none}.zoom-left-appear.zoom-left-appear-active,.zoom-left-enter.zoom-left-enter-active{animation-name:antZoomLeftIn;animation-play-state:running}.zoom-left-leave.zoom-left-leave-active{animation-name:antZoomLeftOut;animation-play-state:running;pointer-events:none}.zk-zoom-right-appear.zk-zoom-right-appear-active,.zk-zoom-right-enter.zk-zoom-right-enter-active{animation-name:antZoomRightIn;animation-play-state:running}.zk-zoom-right-leave.zk-zoom-right-leave-active{animation-name:antZoomRightOut;animation-play-state:running;pointer-events:none}.zoom-right-appear.zoom-right-appear-active,.zoom-right-enter.zoom-right-enter-active{animation-name:antZoomRightIn;animation-play-state:running}.zoom-right-leave.zoom-right-leave-active{animation-name:antZoomRightOut;animation-play-state:running;pointer-events:none}@keyframes antZoomIn{0%{opacity:0;transform:scale(.2)}to{opacity:1;transform:scale(1)}}@keyframes antZoomOut{0%{transform:scale(1)}to{opacity:0;transform:scale(.2)}}@keyframes antZoomBigIn{0%{opacity:0;transform:scale(.8)}to{opacity:1;transform:scale(1)}}@keyframes antZoomBigOut{0%{transform:scale(1)}to{opacity:0;transform:scale(.8)}}@keyframes antZoomUpIn{0%{opacity:0;transform:scale(.8);transform-origin:50% 0}to{transform:scale(1);transform-origin:50% 0}}@keyframes antZoomUpOut{0%{transform:scale(1);transform-origin:50% 0}to{opacity:0;transform:scale(.8);transform-origin:50% 0}}@keyframes antZoomLeftIn{0%{opacity:0;transform:scale(.8);transform-origin:0 50%}to{transform:scale(1);transform-origin:0 50%}}@keyframes antZoomLeftOut{0%{transform:scale(1);transform-origin:0 50%}to{opacity:0;transform:scale(.8);transform-origin:0 50%}}@keyframes antZoomRightIn{0%{opacity:0;transform:scale(.8);transform-origin:100% 50%}to{transform:scale(1);transform-origin:100% 50%}}@keyframes antZoomRightOut{0%{transform:scale(1);transform-origin:100% 50%}to{opacity:0;transform:scale(.8);transform-origin:100% 50%}}@keyframes antZoomDownIn{0%{opacity:0;transform:scale(.8);transform-origin:50% 100%}to{transform:scale(1);transform-origin:50% 100%}}@keyframes antZoomDownOut{0%{transform:scale(1);transform-origin:50% 100%}to{opacity:0;transform:scale(.8);transform-origin:50% 100%}}.ant-motion-collapse-legacy{overflow:hidden}.ant-motion-collapse,.ant-motion-collapse-legacy-active{transition:height .2s cubic-bezier(.645, .045, .355, 1),opacity .2s cubic-bezier(.645, .045, .355, 1)!important}.ant-motion-collapse{overflow:hidden}.h2{font-family:ZeekrHeadline;font-size:40px;font-weight:400;line-height:1.1}@media screen and (min-width:576px){.h2{font-size:56px}}@media screen and (min-width:992px){.h2{font-size:64px}}.h3{font-family:ZeekrHeadline;font-size:28px;font-weight:400;line-height:1.1}@media screen and (min-width:576px){.h3{font-size:32px}}@media screen and (min-width:992px){.h3{font-size:48px}}.h4{font-family:ZeekrHeadline;font-size:24px;font-weight:400;line-height:1.1}@media screen and (min-width:576px){.h4{font-size:28px}}@media screen and (min-width:992px){.h4{font-size:32px}}.h5{font-family:ZeekrHeadline;font-size:20px;font-weight:400;line-height:1.4}@media screen and (min-width:576px){.h5{font-size:20px}}@media screen and (min-width:992px){.h5{font-size:24px}}.body1{font-family:ZeekrText;font-size:22px;font-weight:400;line-height:1.4}@media screen and (min-width:576px){.body1{font-size:22px}}@media screen and (min-width:992px){.body1{font-size:30px}}.body2{font-family:ZeekrText;font-size:20px;font-weight:400;line-height:1.4}@media screen and (min-width:576px){.body2{font-size:20px}}@media screen and (min-width:992px){.body2{font-size:24px}}.body3{font-family:ZeekrText;font-size:18px;font-weight:400;line-height:1.4}@media screen and (min-width:576px){.body3{font-size:18px}}@media screen and (min-width:992px){.body3{font-size:20px}}.body4{font-family:ZeekrText;font-size:18px;font-weight:400;line-height:1.4}@media screen and (min-width:576px){.body4{font-size:18px}}@media screen and (min-width:992px){.body4{font-size:18px}}.body5{font-family:ZeekrText;font-size:16px;font-weight:400;line-height:1.4}@media screen and (min-width:576px){.body5{font-size:16px}}@media screen and (min-width:992px){.body5{font-size:16px}}.body6{font-family:ZeekrText;font-size:14px;font-weight:400;line-height:1.4}@media screen and (min-width:576px){.body6{font-size:14px}}@media screen and (min-width:992px){.body6{font-size:14px}}.body7{font-family:ZeekrText;font-size:12px;font-weight:400;line-height:1.4}@media screen and (min-width:576px){.body7{font-size:12px}}@media screen and (min-width:992px){.body7{font-size:12px}}.mb-2{margin-bottom:2px}.mb-4{margin-bottom:4px}.mb-12{margin-bottom:12px}.mb-24{margin-bottom:24px}.mt-2{margin-top:2px}/*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/affix/style/index.less ***!
  \**********************************************************************************************************************************************************************************************************************************************************//*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/alert/style/index.less ***!
  \**********************************************************************************************************************************************************************************************************************************************************/.zk-alert.zk-alert-motion-leave-active{margin-bottom:0!important;max-height:0;opacity:0;padding-bottom:0;padding-top:0}/*!***********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/anchor/style/index.less ***!
  \***********************************************************************************************************************************************************************************************************************************************************/.zk-anchor-link-active>.zk-anchor-link-title{color:var(--zk-primary-color)}/*!******************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/auto-complete/style/index.less ***!
  \******************************************************************************************************************************************************************************************************************************************************************//*!***********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/select/style/index.less ***!
  \***********************************************************************************************************************************************************************************************************************************************************/.zk-select-single.zk-select-show-arrow .zk-select-selection-search{right:31px}.zk-select-single.zk-select-show-arrow .zk-select-selection-item,.zk-select-single.zk-select-show-arrow .zk-select-selection-placeholder{padding-right:20px}.zk-select-single.zk-select-open .zk-select-selection-item{color:#bfbfbf}.zk-select-single.zk-select-sm:not(.zk-select-customize-input).zk-select-show-arrow .zk-select-selection-search{right:31px}.zk-select-single.zk-select-sm:not(.zk-select-customize-input).zk-select-show-arrow .zk-select-selection-item,.zk-select-single.zk-select-sm:not(.zk-select-customize-input).zk-select-show-arrow .zk-select-selection-placeholder{padding-right:24px}.zk-select-show-search.zk-select-multiple .zk-select-selector{cursor:text}.zk-select-multiple.zk-select-show-arrow .zk-select-selector{padding-right:28px}.zk-select-show-search.zk-select:not(.zk-select-customize-input) .zk-select-selector{cursor:text}.zk-select-show-search.zk-select:not(.zk-select-customize-input) .zk-select-selector input{cursor:auto}.zk-select-open:not(.zk-select-show-search) .zk-select-arrow{transform:rotate(180deg)}.zk-select-dropdown{background-color:#fff;border-radius:4px;box-shadow:0 3px 6px -4px rgba(0,0,0,.12),0 6px 16px 0 rgba(0,0,0,.08),0 9px 28px 8px rgba(0,0,0,.05);box-sizing:border-box;color:rgba(0,0,0,.85);font-feature-settings:"tnum";font-size:16px;font-variant:tabular-nums;font-variant:normal;left:-9999px;line-height:1.4;list-style:none;margin:0;outline:0;overflow:hidden;padding:0;position:absolute;top:-9999px;z-index:1050}.zk-select-dropdown.zk-slide-up-appear.zk-slide-up-appear-active.zk-select-dropdown-placement-bottomLeft,.zk-select-dropdown.zk-slide-up-enter.zk-slide-up-enter-active.zk-select-dropdown-placement-bottomLeft{animation-name:antSlideUpIn}.zk-select-dropdown.zk-slide-up-appear.zk-slide-up-appear-active.zk-select-dropdown-placement-topLeft,.zk-select-dropdown.zk-slide-up-enter.zk-slide-up-enter-active.zk-select-dropdown-placement-topLeft{animation-name:antSlideDownIn}.zk-select-dropdown.zk-slide-up-leave.zk-slide-up-leave-active.zk-select-dropdown-placement-bottomLeft{animation-name:antSlideUpOut}.zk-select-dropdown.zk-slide-up-leave.zk-slide-up-leave-active.zk-select-dropdown-placement-topLeft{animation-name:antSlideDownOut}.zk-select-dropdown-hidden{display:none}.zk-select-dropdown-empty{color:rgba(0,0,0,.25)}.zk-select-item-option-active:not(.zk-select-item-option-disabled){background-color:#ebebeb}.zk-select-dropdown-rtl{direction:rtl}.zk-select-dropdown-rtl .zk-select-item-option-grouped{padding-left:16px;padding-right:32px}.zk-select-rtl.zk-select-multiple.zk-select-show-arrow .zk-select-selector{padding-left:28px;padding-right:15.8px}.zk-select-rtl.zk-select-single.zk-select-show-arrow .zk-select-selection-search{left:31px;right:15px}.zk-select-rtl.zk-select-single.zk-select-show-arrow .zk-select-selection-item,.zk-select-rtl.zk-select-single.zk-select-show-arrow .zk-select-selection-placeholder{padding-left:20px;padding-right:0}.zk-select-rtl.zk-select-single.zk-select-sm:not(.zk-select-customize-input).zk-select-show-arrow .zk-select-selection-search{right:6px}.zk-select-rtl.zk-select-single.zk-select-sm:not(.zk-select-customize-input).zk-select-show-arrow .zk-select-selection-item,.zk-select-rtl.zk-select-single.zk-select-sm:not(.zk-select-customize-input).zk-select-show-arrow .zk-select-selection-placeholder{padding-left:24px;padding-right:0}/*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/empty/style/index.less ***!
  \**********************************************************************************************************************************************************************************************************************************************************//*!***********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/avatar/style/index.less ***!
  \***********************************************************************************************************************************************************************************************************************************************************/.zk-avatar-group-popover .zk-avatar+.zk-avatar{margin-left:3px}.zk-avatar-group-popover.zk-popover-rtl .zk-avatar+.zk-avatar{margin-left:0;margin-right:3px}/*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/back-top/style/index.less ***!
  \*************************************************************************************************************************************************************************************************************************************************************//*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/badge/style/index.less ***!
  \**********************************************************************************************************************************************************************************************************************************************************/@keyframes antStatusProcessing{0%{opacity:.5;transform:scale(.8)}to{opacity:0;transform:scale(2.4)}}@keyframes antZoomBadgeIn{0%{opacity:0;transform:scale(0) translate(50%,-50%)}to{transform:scale(1) translate(50%,-50%)}}@keyframes antZoomBadgeOut{0%{transform:scale(1) translate(50%,-50%)}to{opacity:0;transform:scale(0) translate(50%,-50%)}}@keyframes antNoWrapperZoomBadgeIn{0%{opacity:0;transform:scale(0)}to{transform:scale(1)}}@keyframes antNoWrapperZoomBadgeOut{0%{transform:scale(1)}to{opacity:0;transform:scale(0)}}@keyframes antBadgeLoadingCircle{0%{transform-origin:50%}to{transform:translate(50%,-50%) rotate(1turn);transform-origin:50%}}/*!***************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/breadcrumb/style/index.less ***!
  \***************************************************************************************************************************************************************************************************************************************************************//*!*********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/menu/style/index.less ***!
  \*********************************************************************************************************************************************************************************************************************************************************/.zk-menu-item-danger.zk-menu-item-active{color:var(--zk-error-color)}.zk-menu-item-danger.zk-menu-item:active{background:#fff1f0}.zk-menu-item:active,.zk-menu-submenu-title:active{background:#f5f6f7}.zk-menu-horizontal>.zk-menu-item-active{background-color:transparent}.zk-menu-inline-collapsed .zk-menu-submenu-arrow:before{transform:rotate(-45deg) translateX(2.5px)}.zk-menu-inline-collapsed .zk-menu-submenu-arrow:after{transform:rotate(45deg) translateX(-2.5px)}.zk-menu-submenu-open.zk-menu-submenu-inline>.zk-menu-submenu-title>.zk-menu-submenu-arrow{transform:translateY(-2px)}.zk-menu-submenu-open.zk-menu-submenu-inline>.zk-menu-submenu-title>.zk-menu-submenu-arrow:after{transform:rotate(-45deg) translateX(-2.5px)}.zk-menu-submenu-open.zk-menu-submenu-inline>.zk-menu-submenu-title>.zk-menu-submenu-arrow:before{transform:rotate(45deg) translateX(2.5px)}.zk-menu-horizontal:not(.zk-menu-dark)>.zk-menu-item-active,.zk-menu-horizontal:not(.zk-menu-dark)>.zk-menu-item-open,.zk-menu-horizontal:not(.zk-menu-dark)>.zk-menu-submenu-active,.zk-menu-horizontal:not(.zk-menu-dark)>.zk-menu-submenu-open{color:var(--zk-primary-color)}.zk-menu-horizontal:not(.zk-menu-dark)>.zk-menu-item-active:after,.zk-menu-horizontal:not(.zk-menu-dark)>.zk-menu-item-open:after,.zk-menu-horizontal:not(.zk-menu-dark)>.zk-menu-submenu-active:after,.zk-menu-horizontal:not(.zk-menu-dark)>.zk-menu-submenu-open:after{border-bottom:2px solid var(--zk-primary-color)}.zk-menu.zk-menu-inline-collapsed{width:80px}.zk-menu.zk-menu-inline-collapsed>.zk-menu-item,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item-group>.zk-menu-item-group-list>.zk-menu-item,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item-group>.zk-menu-item-group-list>.zk-menu-submenu>.zk-menu-submenu-title,.zk-menu.zk-menu-inline-collapsed>.zk-menu-submenu>.zk-menu-submenu-title{left:0;padding:0 calc(50% - 9px);text-overflow:clip}.zk-menu.zk-menu-inline-collapsed>.zk-menu-item .zk-menu-submenu-arrow,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item-group>.zk-menu-item-group-list>.zk-menu-item .zk-menu-submenu-arrow,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item-group>.zk-menu-item-group-list>.zk-menu-submenu>.zk-menu-submenu-title .zk-menu-submenu-arrow,.zk-menu.zk-menu-inline-collapsed>.zk-menu-submenu>.zk-menu-submenu-title .zk-menu-submenu-arrow{opacity:0}.zk-menu.zk-menu-inline-collapsed>.zk-menu-item .anticon,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item .zk-menu-item-icon,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item-group>.zk-menu-item-group-list>.zk-menu-item .anticon,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item-group>.zk-menu-item-group-list>.zk-menu-item .zk-menu-item-icon,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item-group>.zk-menu-item-group-list>.zk-menu-submenu>.zk-menu-submenu-title .anticon,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item-group>.zk-menu-item-group-list>.zk-menu-submenu>.zk-menu-submenu-title .zk-menu-item-icon,.zk-menu.zk-menu-inline-collapsed>.zk-menu-submenu>.zk-menu-submenu-title .anticon,.zk-menu.zk-menu-inline-collapsed>.zk-menu-submenu>.zk-menu-submenu-title .zk-menu-item-icon{font-size:18px;line-height:40px;margin:0}.zk-menu.zk-menu-inline-collapsed>.zk-menu-item .anticon+span,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item .zk-menu-item-icon+span,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item-group>.zk-menu-item-group-list>.zk-menu-item .anticon+span,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item-group>.zk-menu-item-group-list>.zk-menu-item .zk-menu-item-icon+span,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item-group>.zk-menu-item-group-list>.zk-menu-submenu>.zk-menu-submenu-title .anticon+span,.zk-menu.zk-menu-inline-collapsed>.zk-menu-item-group>.zk-menu-item-group-list>.zk-menu-submenu>.zk-menu-submenu-title .zk-menu-item-icon+span,.zk-menu.zk-menu-inline-collapsed>.zk-menu-submenu>.zk-menu-submenu-title .anticon+span,.zk-menu.zk-menu-inline-collapsed>.zk-menu-submenu>.zk-menu-submenu-title .zk-menu-item-icon+span{display:inline-block;opacity:0}.zk-menu.zk-menu-inline-collapsed .anticon,.zk-menu.zk-menu-inline-collapsed .zk-menu-item-icon{display:inline-block}.zk-menu.zk-menu-inline-collapsed-tooltip{pointer-events:none}.zk-menu.zk-menu-inline-collapsed-tooltip .anticon,.zk-menu.zk-menu-inline-collapsed-tooltip .zk-menu-item-icon{display:none}.zk-menu.zk-menu-inline-collapsed-tooltip a{color:hsla(0,0%,100%,.85)}.zk-menu.zk-menu-inline-collapsed .zk-menu-item-group-title{overflow:hidden;padding-left:4px;padding-right:4px;text-overflow:ellipsis;white-space:nowrap}.zk-menu-root.zk-menu-inline-collapsed .zk-menu-item>.zk-menu-inline-collapsed-noicon,.zk-menu-root.zk-menu-inline-collapsed .zk-menu-submenu .zk-menu-submenu-title>.zk-menu-inline-collapsed-noicon{font-size:18px;text-align:center}.zk-menu-inline-collapsed-tooltip a,.zk-menu-inline-collapsed-tooltip a:hover{color:#fff}.zk-menu-light .zk-menu-item-active,.zk-menu-light .zk-menu-submenu-active,.zk-menu-light .zk-menu:not(.zk-menu-inline) .zk-menu-submenu-open{color:var(--zk-primary-color)}.zk-menu-dark .zk-menu-item-active,.zk-menu-dark .zk-menu-submenu-active,.zk-menu-dark .zk-menu-submenu-open{background-color:transparent;color:#fff}.zk-menu-dark .zk-menu-item-active>a,.zk-menu-dark .zk-menu-item-active>span>a,.zk-menu-dark .zk-menu-submenu-active>a,.zk-menu-dark .zk-menu-submenu-active>span>a,.zk-menu-dark .zk-menu-submenu-open>a,.zk-menu-dark .zk-menu-submenu-open>span>a{color:#fff}.zk-menu-dark .zk-menu-item-active>.zk-menu-submenu-title>.zk-menu-submenu-arrow,.zk-menu-dark .zk-menu-submenu-active>.zk-menu-submenu-title>.zk-menu-submenu-arrow,.zk-menu-dark .zk-menu-submenu-open>.zk-menu-submenu-title>.zk-menu-submenu-arrow{opacity:1}.zk-menu-dark .zk-menu-item-active>.zk-menu-submenu-title>.zk-menu-submenu-arrow:after,.zk-menu-dark .zk-menu-item-active>.zk-menu-submenu-title>.zk-menu-submenu-arrow:before,.zk-menu-dark .zk-menu-submenu-active>.zk-menu-submenu-title>.zk-menu-submenu-arrow:after,.zk-menu-dark .zk-menu-submenu-active>.zk-menu-submenu-title>.zk-menu-submenu-arrow:before,.zk-menu-dark .zk-menu-submenu-open>.zk-menu-submenu-title>.zk-menu-submenu-arrow:after,.zk-menu-dark .zk-menu-submenu-open>.zk-menu-submenu-title>.zk-menu-submenu-arrow:before{background:#fff}.zk-menu-rtl.zk-menu-inline-collapsed.zk-menu-vertical .zk-menu-submenu-title{padding:0 calc(50% - 9px)}/*!************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/tooltip/style/index.less ***!
  \************************************************************************************************************************************************************************************************************************************************************/.zk-tooltip{box-sizing:border-box;color:rgba(0,0,0,.85);display:block;font-feature-settings:"tnum";font-size:16px;font-variant:tabular-nums;line-height:1.4;list-style:none;margin:0;max-width:250px;padding:0;position:absolute;visibility:visible;width:-moz-max-content;width:max-content;z-index:1070}.zk-tooltip-hidden{display:none}.zk-tooltip-placement-top,.zk-tooltip-placement-topLeft,.zk-tooltip-placement-topRight{padding-bottom:8px}.zk-tooltip-placement-right,.zk-tooltip-placement-rightBottom,.zk-tooltip-placement-rightTop{padding-left:8px}.zk-tooltip-placement-bottom,.zk-tooltip-placement-bottomLeft,.zk-tooltip-placement-bottomRight{padding-top:8px}.zk-tooltip-placement-left,.zk-tooltip-placement-leftBottom,.zk-tooltip-placement-leftTop{padding-right:8px}.zk-tooltip-inner{color:#fff;min-height:32px;min-width:30px;padding:6px 8px;text-align:left;text-decoration:none;word-wrap:break-word;background-color:rgba(0,0,0,.75);border-radius:4px;box-shadow:0 3px 6px -4px rgba(0,0,0,.12),0 6px 16px 0 rgba(0,0,0,.08),0 9px 28px 8px rgba(0,0,0,.05)}.zk-tooltip-arrow{background:0 0;display:block;height:13.07106781px;overflow:hidden;pointer-events:none;position:absolute;width:13.07106781px}.zk-tooltip-arrow-content{background-color:rgba(0,0,0,.75);bottom:0;content:"";display:block;height:5px;left:0;margin:auto;pointer-events:auto;position:absolute;right:0;top:0;width:5px}.zk-tooltip-placement-top .zk-tooltip-arrow,.zk-tooltip-placement-topLeft .zk-tooltip-arrow,.zk-tooltip-placement-topRight .zk-tooltip-arrow{bottom:-5.07106781px}.zk-tooltip-placement-top .zk-tooltip-arrow-content,.zk-tooltip-placement-topLeft .zk-tooltip-arrow-content,.zk-tooltip-placement-topRight .zk-tooltip-arrow-content{box-shadow:3px 3px 7px rgba(0,0,0,.07);transform:translateY(-6.53553391px) rotate(45deg)}.zk-tooltip-placement-top .zk-tooltip-arrow{left:50%;transform:translateX(-50%)}.zk-tooltip-placement-topLeft .zk-tooltip-arrow{left:13px}.zk-tooltip-placement-topRight .zk-tooltip-arrow{right:13px}.zk-tooltip-placement-right .zk-tooltip-arrow,.zk-tooltip-placement-rightBottom .zk-tooltip-arrow,.zk-tooltip-placement-rightTop .zk-tooltip-arrow{left:-5.07106781px}.zk-tooltip-placement-right .zk-tooltip-arrow-content,.zk-tooltip-placement-rightBottom .zk-tooltip-arrow-content,.zk-tooltip-placement-rightTop .zk-tooltip-arrow-content{box-shadow:-3px 3px 7px rgba(0,0,0,.07);transform:translateX(6.53553391px) rotate(45deg)}.zk-tooltip-placement-right .zk-tooltip-arrow{top:50%;transform:translateY(-50%)}.zk-tooltip-placement-rightTop .zk-tooltip-arrow{top:5px}.zk-tooltip-placement-rightBottom .zk-tooltip-arrow{bottom:5px}.zk-tooltip-placement-left .zk-tooltip-arrow,.zk-tooltip-placement-leftBottom .zk-tooltip-arrow,.zk-tooltip-placement-leftTop .zk-tooltip-arrow{right:-5.07106781px}.zk-tooltip-placement-left .zk-tooltip-arrow-content,.zk-tooltip-placement-leftBottom .zk-tooltip-arrow-content,.zk-tooltip-placement-leftTop .zk-tooltip-arrow-content{box-shadow:3px -3px 7px rgba(0,0,0,.07);transform:translateX(-6.53553391px) rotate(45deg)}.zk-tooltip-placement-left .zk-tooltip-arrow{top:50%;transform:translateY(-50%)}.zk-tooltip-placement-leftTop .zk-tooltip-arrow{top:5px}.zk-tooltip-placement-leftBottom .zk-tooltip-arrow{bottom:5px}.zk-tooltip-placement-bottom .zk-tooltip-arrow,.zk-tooltip-placement-bottomLeft .zk-tooltip-arrow,.zk-tooltip-placement-bottomRight .zk-tooltip-arrow{top:-5.07106781px}.zk-tooltip-placement-bottom .zk-tooltip-arrow-content,.zk-tooltip-placement-bottomLeft .zk-tooltip-arrow-content,.zk-tooltip-placement-bottomRight .zk-tooltip-arrow-content{box-shadow:-3px -3px 7px rgba(0,0,0,.07);transform:translateY(6.53553391px) rotate(45deg)}.zk-tooltip-placement-bottom .zk-tooltip-arrow{left:50%;transform:translateX(-50%)}.zk-tooltip-placement-bottomLeft .zk-tooltip-arrow{left:13px}.zk-tooltip-placement-bottomRight .zk-tooltip-arrow{right:13px}.zk-tooltip-magenta .zk-tooltip-arrow-content,.zk-tooltip-magenta .zk-tooltip-inner,.zk-tooltip-pink .zk-tooltip-arrow-content,.zk-tooltip-pink .zk-tooltip-inner{background-color:#eb2f96}.zk-tooltip-red .zk-tooltip-arrow-content,.zk-tooltip-red .zk-tooltip-inner{background-color:#f5222d}.zk-tooltip-volcano .zk-tooltip-arrow-content,.zk-tooltip-volcano .zk-tooltip-inner{background-color:#fa541c}.zk-tooltip-orange .zk-tooltip-arrow-content,.zk-tooltip-orange .zk-tooltip-inner{background-color:#fa8c16}.zk-tooltip-yellow .zk-tooltip-arrow-content,.zk-tooltip-yellow .zk-tooltip-inner{background-color:#fadb14}.zk-tooltip-gold .zk-tooltip-arrow-content,.zk-tooltip-gold .zk-tooltip-inner{background-color:#faad14}.zk-tooltip-cyan .zk-tooltip-arrow-content,.zk-tooltip-cyan .zk-tooltip-inner{background-color:#13c2c2}.zk-tooltip-lime .zk-tooltip-arrow-content,.zk-tooltip-lime .zk-tooltip-inner{background-color:#a0d911}.zk-tooltip-green .zk-tooltip-arrow-content,.zk-tooltip-green .zk-tooltip-inner{background-color:#52c41a}.zk-tooltip-blue .zk-tooltip-arrow-content,.zk-tooltip-blue .zk-tooltip-inner{background-color:#24292b}.zk-tooltip-geekblue .zk-tooltip-arrow-content,.zk-tooltip-geekblue .zk-tooltip-inner{background-color:#2f54eb}.zk-tooltip-purple .zk-tooltip-arrow-content,.zk-tooltip-purple .zk-tooltip-inner{background-color:#722ed1}.zk-tooltip-rtl{direction:rtl}.zk-tooltip-rtl .zk-tooltip-inner{text-align:right}/*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/dropdown/style/index.less ***!
  \*************************************************************************************************************************************************************************************************************************************************************/.zk-dropdown-menu-item.zk-dropdown-menu-item-danger{color:var(--zk-error-color)}.zk-dropdown-menu-item.zk-dropdown-menu-item-danger:hover{background-color:var(--zk-error-color);color:#fff}.zk-dropdown{box-sizing:border-box;color:rgba(0,0,0,.85);display:block;font-feature-settings:"tnum";font-size:16px;font-variant:tabular-nums;left:-9999px;line-height:1.4;list-style:none;margin:0;padding:0;position:absolute;top:-9999px;z-index:1050}.zk-dropdown:before{bottom:-4px;content:" ";left:-7px;opacity:.0001;position:absolute;right:0;top:-4px;z-index:-9999}.zk-dropdown-wrap{position:relative}.zk-dropdown-wrap .zk-btn>.anticon-down{font-size:10px}.zk-dropdown-wrap .anticon-down:before{transition:transform .2s}.zk-dropdown-wrap-open .anticon-down:before{transform:rotate(180deg)}.zk-dropdown-hidden,.zk-dropdown-menu-hidden,.zk-dropdown-menu-submenu-hidden{display:none}.zk-dropdown-show-arrow.zk-dropdown-placement-topCenter,.zk-dropdown-show-arrow.zk-dropdown-placement-topLeft,.zk-dropdown-show-arrow.zk-dropdown-placement-topRight{padding-bottom:10px}.zk-dropdown-show-arrow.zk-dropdown-placement-bottomCenter,.zk-dropdown-show-arrow.zk-dropdown-placement-bottomLeft,.zk-dropdown-show-arrow.zk-dropdown-placement-bottomRight{padding-top:10px}.zk-dropdown-arrow{background:0 0;border-style:solid;border-width:4.24264069px;display:block;height:8.48528137px;position:absolute;transform:rotate(45deg);width:8.48528137px;z-index:1}.zk-dropdown-placement-topCenter>.zk-dropdown-arrow,.zk-dropdown-placement-topLeft>.zk-dropdown-arrow,.zk-dropdown-placement-topRight>.zk-dropdown-arrow{border-color:transparent #fff #fff transparent;bottom:6.2px;box-shadow:3px 3px 7px rgba(0,0,0,.07)}.zk-dropdown-placement-topCenter>.zk-dropdown-arrow{left:50%;transform:translateX(-50%) rotate(45deg)}.zk-dropdown-placement-topLeft>.zk-dropdown-arrow{left:16px}.zk-dropdown-placement-topRight>.zk-dropdown-arrow{right:16px}.zk-dropdown-placement-bottomCenter>.zk-dropdown-arrow,.zk-dropdown-placement-bottomLeft>.zk-dropdown-arrow,.zk-dropdown-placement-bottomRight>.zk-dropdown-arrow{border-color:#fff transparent transparent #fff;box-shadow:-2px -2px 5px rgba(0,0,0,.06);top:6px}.zk-dropdown-placement-bottomCenter>.zk-dropdown-arrow{left:50%;transform:translateX(-50%) rotate(45deg)}.zk-dropdown-placement-bottomLeft>.zk-dropdown-arrow{left:16px}.zk-dropdown-placement-bottomRight>.zk-dropdown-arrow{right:16px}.zk-dropdown-menu{background-clip:padding-box;background-color:#fff;border-radius:4px;box-shadow:0 3px 6px -4px rgba(0,0,0,.12),0 6px 16px 0 rgba(0,0,0,.08),0 9px 28px 8px rgba(0,0,0,.05);list-style-type:none;margin:0;outline:0;padding:0;position:relative;text-align:left}.zk-dropdown-menu-item-group-title{color:rgba(0,0,0,.45);padding:5px 16px;transition:all .3s}.zk-dropdown-menu-submenu-popup{background:0 0;box-shadow:none;position:absolute;transform-origin:0 0;z-index:1050}.zk-dropdown-menu-submenu-popup li,.zk-dropdown-menu-submenu-popup ul{list-style:none}.zk-dropdown-menu-submenu-popup ul{margin-left:.3em;margin-right:.3em}.zk-dropdown-menu-item{align-items:center;display:flex;position:relative}.zk-dropdown-menu-item-icon{font-size:12px;margin-right:8px;min-width:12px}.zk-dropdown-menu-title-content{flex:auto;white-space:nowrap}.zk-dropdown-menu-title-content>a{color:inherit;transition:all .3s}.zk-dropdown-menu-title-content>a:hover{color:inherit}.zk-dropdown-menu-title-content>a:after{bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-dropdown-menu-item,.zk-dropdown-menu-submenu-title{clear:both;color:rgba(0,0,0,.85);cursor:pointer;font-size:16px;font-weight:400;line-height:54px;margin:0;padding:0 16px;transition:all .3s}.zk-dropdown-menu-item:first-child,.zk-dropdown-menu-submenu-title:first-child{border-radius:4px 4px 0 0}.zk-dropdown-menu-item:last-child,.zk-dropdown-menu-submenu-title:last-child{border-radius:0 0 4px 4px}.zk-dropdown-menu-item-selected,.zk-dropdown-menu-submenu-title-selected{background-color:#ebebeb;color:var(--zk-primary-color)}.zk-dropdown-menu-item:hover,.zk-dropdown-menu-submenu-title:hover{background-color:#f5f5f5}.zk-dropdown-menu-item-disabled,.zk-dropdown-menu-submenu-title-disabled{color:rgba(0,0,0,.25);cursor:not-allowed}.zk-dropdown-menu-item-disabled:hover,.zk-dropdown-menu-submenu-title-disabled:hover{background-color:#fff;color:rgba(0,0,0,.25);cursor:not-allowed}.zk-dropdown-menu-item-disabled a,.zk-dropdown-menu-submenu-title-disabled a{pointer-events:none}.zk-dropdown-menu-item-divider,.zk-dropdown-menu-submenu-title-divider{background-color:#f0f0f0;height:1px;line-height:0;margin:4px 0;overflow:hidden}.zk-dropdown-menu-item .zk-dropdown-menu-submenu-expand-icon,.zk-dropdown-menu-submenu-title .zk-dropdown-menu-submenu-expand-icon{position:absolute;right:8px}.zk-dropdown-menu-item .zk-dropdown-menu-submenu-expand-icon .zk-dropdown-menu-submenu-arrow-icon,.zk-dropdown-menu-submenu-title .zk-dropdown-menu-submenu-expand-icon .zk-dropdown-menu-submenu-arrow-icon{color:rgba(0,0,0,.45);font-size:10px;font-style:normal;margin-right:0!important}.zk-dropdown-menu-item-group-list{list-style:none;margin:0 8px;padding:0}.zk-dropdown-menu-submenu-title{padding-right:28px}.zk-dropdown-menu-submenu-vertical{position:relative}.zk-dropdown-menu-submenu-vertical>.zk-dropdown-menu{left:100%;margin-left:4px;min-width:100%;position:absolute;top:0;transform-origin:0 0}.zk-dropdown-menu-submenu.zk-dropdown-menu-submenu-disabled .zk-dropdown-menu-submenu-title,.zk-dropdown-menu-submenu.zk-dropdown-menu-submenu-disabled .zk-dropdown-menu-submenu-title .zk-dropdown-menu-submenu-arrow-icon{background-color:#fff;color:rgba(0,0,0,.25);cursor:not-allowed}.zk-dropdown-menu-submenu-selected .zk-dropdown-menu-submenu-title{color:var(--zk-primary-color)}.zk-dropdown.zk-slide-down-appear.zk-slide-down-appear-active.zk-dropdown-placement-bottomCenter,.zk-dropdown.zk-slide-down-appear.zk-slide-down-appear-active.zk-dropdown-placement-bottomLeft,.zk-dropdown.zk-slide-down-appear.zk-slide-down-appear-active.zk-dropdown-placement-bottomRight,.zk-dropdown.zk-slide-down-enter.zk-slide-down-enter-active.zk-dropdown-placement-bottomCenter,.zk-dropdown.zk-slide-down-enter.zk-slide-down-enter-active.zk-dropdown-placement-bottomLeft,.zk-dropdown.zk-slide-down-enter.zk-slide-down-enter-active.zk-dropdown-placement-bottomRight{animation-name:antSlideUpIn}.zk-dropdown.zk-slide-up-appear.zk-slide-up-appear-active.zk-dropdown-placement-topCenter,.zk-dropdown.zk-slide-up-appear.zk-slide-up-appear-active.zk-dropdown-placement-topLeft,.zk-dropdown.zk-slide-up-appear.zk-slide-up-appear-active.zk-dropdown-placement-topRight,.zk-dropdown.zk-slide-up-enter.zk-slide-up-enter-active.zk-dropdown-placement-topCenter,.zk-dropdown.zk-slide-up-enter.zk-slide-up-enter-active.zk-dropdown-placement-topLeft,.zk-dropdown.zk-slide-up-enter.zk-slide-up-enter-active.zk-dropdown-placement-topRight{animation-name:antSlideDownIn}.zk-dropdown.zk-slide-down-leave.zk-slide-down-leave-active.zk-dropdown-placement-bottomCenter,.zk-dropdown.zk-slide-down-leave.zk-slide-down-leave-active.zk-dropdown-placement-bottomLeft,.zk-dropdown.zk-slide-down-leave.zk-slide-down-leave-active.zk-dropdown-placement-bottomRight{animation-name:antSlideUpOut}.zk-dropdown.zk-slide-up-leave.zk-slide-up-leave-active.zk-dropdown-placement-topCenter,.zk-dropdown.zk-slide-up-leave.zk-slide-up-leave-active.zk-dropdown-placement-topLeft,.zk-dropdown.zk-slide-up-leave.zk-slide-up-leave-active.zk-dropdown-placement-topRight{animation-name:antSlideDownOut}.zk-dropdown-button>.anticon.anticon-down,.zk-dropdown-link>.anticon.anticon-down,.zk-dropdown-trigger>.anticon.anticon-down{font-size:10px;vertical-align:baseline}.zk-dropdown-button{white-space:nowrap}.zk-dropdown-button.zk-btn-group>.zk-btn-loading,.zk-dropdown-button.zk-btn-group>.zk-btn-loading+.zk-btn{cursor:default;pointer-events:none}.zk-dropdown-button.zk-btn-group>.zk-btn-loading+.zk-btn:before{display:block}.zk-dropdown-button.zk-btn-group>.zk-btn:last-child:not(:first-child):not(.zk-btn-icon-only){padding-left:8px;padding-right:8px}.zk-dropdown-menu-dark,.zk-dropdown-menu-dark .zk-dropdown-menu{background:#001529}.zk-dropdown-menu-dark .zk-dropdown-menu-item,.zk-dropdown-menu-dark .zk-dropdown-menu-item .zk-dropdown-menu-submenu-arrow:after,.zk-dropdown-menu-dark .zk-dropdown-menu-item>.anticon+span>a,.zk-dropdown-menu-dark .zk-dropdown-menu-item>.anticon+span>a .zk-dropdown-menu-submenu-arrow:after,.zk-dropdown-menu-dark .zk-dropdown-menu-item>a,.zk-dropdown-menu-dark .zk-dropdown-menu-item>a .zk-dropdown-menu-submenu-arrow:after,.zk-dropdown-menu-dark .zk-dropdown-menu-submenu-title,.zk-dropdown-menu-dark .zk-dropdown-menu-submenu-title .zk-dropdown-menu-submenu-arrow:after{color:hsla(0,0%,100%,.65)}.zk-dropdown-menu-dark .zk-dropdown-menu-item:hover,.zk-dropdown-menu-dark .zk-dropdown-menu-item>.anticon+span>a:hover,.zk-dropdown-menu-dark .zk-dropdown-menu-item>a:hover,.zk-dropdown-menu-dark .zk-dropdown-menu-submenu-title:hover{background:0 0;color:#fff}.zk-dropdown-menu-dark .zk-dropdown-menu-item-selected,.zk-dropdown-menu-dark .zk-dropdown-menu-item-selected:hover,.zk-dropdown-menu-dark .zk-dropdown-menu-item-selected>a{background:var(--zk-primary-color);color:#fff}.zk-dropdown-rtl{direction:rtl}.zk-dropdown-rtl.zk-dropdown:before{left:0;right:-7px}.zk-dropdown-menu-submenu-rtl .zk-dropdown-menu-item-group-title,.zk-dropdown-menu.zk-dropdown-menu-rtl,.zk-dropdown-rtl .zk-dropdown-menu-item-group-title{direction:rtl;text-align:right}.zk-dropdown-menu-submenu-popup.zk-dropdown-menu-submenu-rtl{transform-origin:100% 0}.zk-dropdown-rtl .zk-dropdown-menu-item,.zk-dropdown-rtl .zk-dropdown-menu-submenu-popup li,.zk-dropdown-rtl .zk-dropdown-menu-submenu-popup ul,.zk-dropdown-rtl .zk-dropdown-menu-submenu-title{text-align:right}.zk-dropdown-rtl .zk-dropdown-menu-item>.anticon:first-child,.zk-dropdown-rtl .zk-dropdown-menu-item>span>.anticon:first-child,.zk-dropdown-rtl .zk-dropdown-menu-submenu-title>.anticon:first-child,.zk-dropdown-rtl .zk-dropdown-menu-submenu-title>span>.anticon:first-child{margin-left:8px;margin-right:0}.zk-dropdown-rtl .zk-dropdown-menu-item .zk-dropdown-menu-submenu-expand-icon,.zk-dropdown-rtl .zk-dropdown-menu-submenu-title .zk-dropdown-menu-submenu-expand-icon{left:8px;right:auto}.zk-dropdown-rtl .zk-dropdown-menu-item .zk-dropdown-menu-submenu-expand-icon .zk-dropdown-menu-submenu-arrow-icon,.zk-dropdown-rtl .zk-dropdown-menu-submenu-title .zk-dropdown-menu-submenu-expand-icon .zk-dropdown-menu-submenu-arrow-icon{margin-left:0!important;transform:scaleX(-1)}.zk-dropdown-rtl .zk-dropdown-menu-submenu-title{padding-left:28px;padding-right:16px}.zk-dropdown-rtl .zk-dropdown-menu-submenu-vertical>.zk-dropdown-menu{left:0;margin-left:0;margin-right:4px;right:100%}/*!***********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/button/style/index.less ***!
  \***********************************************************************************************************************************************************************************************************************************************************/.zk-btn{background-image:none;background:0 0;border:1px solid #000;border-radius:999px;box-shadow:0 2px 0 rgba(0,0,0,.015);color:#000;cursor:pointer;display:inline-block;font-size:16px;font-weight:400;height:48px;line-height:1.4;padding:11.8px 24px;position:relative;text-align:center;touch-action:manipulation;transition:all .3s cubic-bezier(.645, .045, .355, 1);-webkit-user-select:none;-moz-user-select:none;user-select:none;white-space:nowrap}.zk-btn,.zk-btn:active,.zk-btn:focus{outline:0}.zk-btn:not([disabled]):hover{text-decoration:none}.zk-btn:not([disabled]):active{box-shadow:none;outline:0}.zk-btn[disabled]{cursor:not-allowed}.zk-btn[disabled]>*{pointer-events:none}.zk-btn>a:only-child{color:currentcolor}.zk-btn>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn:hover{border-color:#000;color:#fff4e2}.zk-btn:hover>a:only-child{color:currentcolor}.zk-btn:hover>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn[disabled],.zk-btn[disabled]:active,.zk-btn[disabled]:focus,.zk-btn[disabled]:hover{background:0 0;border-color:#b2b2b2;box-shadow:none;color:#b2b2b2;text-shadow:none}.zk-btn[disabled]:active>a:only-child,.zk-btn[disabled]:focus>a:only-child,.zk-btn[disabled]:hover>a:only-child,.zk-btn[disabled]>a:only-child{color:currentcolor}.zk-btn[disabled]:active>a:only-child:after,.zk-btn[disabled]:focus>a:only-child:after,.zk-btn[disabled]:hover>a:only-child:after,.zk-btn[disabled]>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn:hover{background:#000;text-decoration:none}.zk-btn>span{display:inline-block}.zk-btn-primary{background:#000;border-color:#000;box-shadow:0 2px 0 rgba(0,0,0,.045);color:#fff;text-shadow:0 -1px 0 rgba(0,0,0,.12)}.zk-btn-primary>a:only-child{color:currentcolor}.zk-btn-primary>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-primary[disabled],.zk-btn-primary[disabled]:active,.zk-btn-primary[disabled]:focus,.zk-btn-primary[disabled]:hover{background:#b2b2b2;border-color:#b2b2b2;box-shadow:none;color:#fff;text-shadow:none}.zk-btn-primary[disabled]:active>a:only-child,.zk-btn-primary[disabled]:focus>a:only-child,.zk-btn-primary[disabled]:hover>a:only-child,.zk-btn-primary[disabled]>a:only-child{color:currentcolor}.zk-btn-primary[disabled]:active>a:only-child:after,.zk-btn-primary[disabled]:focus>a:only-child:after,.zk-btn-primary[disabled]:hover>a:only-child:after,.zk-btn-primary[disabled]>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-highlight{background:#ff5841;border-color:#ff5841;box-shadow:0 2px 0 rgba(0,0,0,.045);color:#fff4e2;text-shadow:0 -1px 0 rgba(0,0,0,.12)}.zk-btn-highlight>a:only-child{color:currentcolor}.zk-btn-highlight>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-highlight:hover{background:#ff7a62;border-color:#ff7a62;color:#fff4e2}.zk-btn-highlight:hover>a:only-child{color:currentcolor}.zk-btn-highlight:hover>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-highlight[disabled],.zk-btn-highlight[disabled]:active,.zk-btn-highlight[disabled]:focus,.zk-btn-highlight[disabled]:hover{background:#b2b2b2;border-color:#b2b2b2;box-shadow:none;color:#fff4e2;text-shadow:none}.zk-btn-highlight[disabled]:active>a:only-child,.zk-btn-highlight[disabled]:focus>a:only-child,.zk-btn-highlight[disabled]:hover>a:only-child,.zk-btn-highlight[disabled]>a:only-child{color:currentcolor}.zk-btn-highlight[disabled]:active>a:only-child:after,.zk-btn-highlight[disabled]:focus>a:only-child:after,.zk-btn-highlight[disabled]:hover>a:only-child:after,.zk-btn-highlight[disabled]>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-filled[disabled]:active{background:#b2b2b2;border-color:#b2b2b2;box-shadow:none;color:#fff4e2;text-shadow:none}.zk-btn-filled[disabled]:active>a:only-child{color:currentcolor}.zk-btn-filled[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-outlined[disabled]:active{background:#b2b2b2;border-color:#b2b2b2;box-shadow:none;color:#fff4e2;text-shadow:none}.zk-btn-outlined[disabled]:active>a:only-child{color:currentcolor}.zk-btn-outlined[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-filled-dark{background:#fff4e2;border-color:#fff4e2;box-shadow:0 2px 0 rgba(0,0,0,.045);color:#000;text-shadow:0 -1px 0 rgba(0,0,0,.12)}.zk-btn-filled-dark>a:only-child{color:currentcolor}.zk-btn-filled-dark>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-filled-dark:hover{background:#ebebeb;border-color:#ebebeb;color:#000}.zk-btn-filled-dark:hover>a:only-child{color:currentcolor}.zk-btn-filled-dark:hover>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-filled-dark[disabled],.zk-btn-filled-dark[disabled]:active,.zk-btn-filled-dark[disabled]:focus,.zk-btn-filled-dark[disabled]:hover{background:#666;border-color:#666;box-shadow:none;color:#939393;text-shadow:none}.zk-btn-filled-dark[disabled]:active>a:only-child,.zk-btn-filled-dark[disabled]:focus>a:only-child,.zk-btn-filled-dark[disabled]:hover>a:only-child,.zk-btn-filled-dark[disabled]>a:only-child{color:currentcolor}.zk-btn-filled-dark[disabled]:active>a:only-child:after,.zk-btn-filled-dark[disabled]:focus>a:only-child:after,.zk-btn-filled-dark[disabled]:hover>a:only-child:after,.zk-btn-filled-dark[disabled]>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-outlined-dark[disabled]:active{border-color:#b2b2b2;color:#b2b2b2}.zk-btn-outlined-dark[disabled]:active{background:0 0;border-color:rgba(255,251,243,.5);box-shadow:none;color:#939393;text-shadow:none}.zk-btn-outlined-dark[disabled]:active>a:only-child{color:currentcolor}.zk-btn-outlined-dark[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-inline[disabled]:active{background:#b2b2b2;border-color:#b2b2b2;box-shadow:none;color:#fff4e2;text-shadow:none}.zk-btn-inline[disabled]:active>a:only-child{color:currentcolor}.zk-btn-inline[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-ghost[disabled]:active{background:0 0;border-color:#b2b2b2;box-shadow:none;color:#b2b2b2;text-shadow:none}.zk-btn-ghost[disabled]:active>a:only-child{color:currentcolor}.zk-btn-ghost[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-dashed[disabled]:active{background:0 0;border-color:#b2b2b2;box-shadow:none;color:#b2b2b2;text-shadow:none}.zk-btn-dashed[disabled]:active>a:only-child{color:currentcolor}.zk-btn-dashed[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-danger[disabled]:active{background:#b2b2b2;border-color:#b2b2b2;box-shadow:none;color:#fff;text-shadow:none}.zk-btn-danger[disabled]:active>a:only-child{color:currentcolor}.zk-btn-danger[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-link[disabled]:active{background:0 0;border-color:#b2b2b2;color:#b2b2b2}.zk-btn-link[disabled]:active{background:0 0;border-color:transparent;box-shadow:none;color:rgba(0,0,0,.25);text-shadow:none}.zk-btn-link[disabled]:active>a:only-child{color:currentcolor}.zk-btn-link[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-text[disabled]:active{background:0 0;border-color:#b2b2b2;color:#b2b2b2}.zk-btn-text[disabled]:active{background:0 0;border-color:transparent;box-shadow:none;color:rgba(0,0,0,.25);text-shadow:none}.zk-btn-text[disabled]:active>a:only-child{color:currentcolor}.zk-btn-text[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-dangerous[disabled]:active{background:0 0;border-color:#b2b2b2;box-shadow:none;color:#b2b2b2;text-shadow:none}.zk-btn-dangerous[disabled]:active>a:only-child{color:currentcolor}.zk-btn-dangerous[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-dangerous.zk-btn-primary[disabled]:active{background:#b2b2b2;border-color:#b2b2b2;box-shadow:none;color:#fff;text-shadow:none}.zk-btn-dangerous.zk-btn-primary[disabled]:active>a:only-child{color:currentcolor}.zk-btn-dangerous.zk-btn-primary[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-dangerous.zk-btn-link[disabled]:active{background:0 0;border-color:#b2b2b2;color:#b2b2b2}.zk-btn-dangerous.zk-btn-link[disabled]:active{background:0 0;border-color:transparent;box-shadow:none;color:rgba(0,0,0,.25);text-shadow:none}.zk-btn-dangerous.zk-btn-link[disabled]:active>a:only-child{color:currentcolor}.zk-btn-dangerous.zk-btn-link[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-dangerous.zk-btn-text[disabled]:active{background:0 0;border-color:#b2b2b2;color:#b2b2b2}.zk-btn-dangerous.zk-btn-text[disabled]:active{background:0 0;border-color:transparent;box-shadow:none;color:rgba(0,0,0,.25);text-shadow:none}.zk-btn-dangerous.zk-btn-text[disabled]:active>a:only-child{color:currentcolor}.zk-btn-dangerous.zk-btn-text[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-round{border-radius:48px;font-size:16px;height:48px;padding:11.8px 24px}.zk-btn:before{background:#fff;border-radius:inherit;bottom:-1px;content:"";display:none;left:-1px;opacity:.35;pointer-events:none;position:absolute;right:-1px;top:-1px;transition:opacity .2s;z-index:1}.zk-btn.zk-btn-loading:active{background:#b2b2b2;border-color:#b2b2b2;box-shadow:none;color:#fff;text-shadow:none}.zk-btn.zk-btn-loading:active>a:only-child{color:currentcolor}.zk-btn.zk-btn-loading:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-group>.zk-btn:active,.zk-btn-group>span>.zk-btn:active{z-index:2}.zk-btn:active>span,.zk-btn:focus>span{position:relative}.zk-btn.zk-btn-background-ghost{border-color:#fff;color:#fff}.zk-btn.zk-btn-background-ghost,.zk-btn.zk-btn-background-ghost:active,.zk-btn.zk-btn-background-ghost:focus,.zk-btn.zk-btn-background-ghost:hover{background:0 0}.zk-btn.zk-btn-background-ghost:focus,.zk-btn.zk-btn-background-ghost:hover{border-color:var(--zk-primary-color-hover);color:var(--zk-primary-color-hover)}.zk-btn.zk-btn-background-ghost:active{border-color:var(--zk-primary-color-active);color:var(--zk-primary-color-active)}.zk-btn.zk-btn-background-ghost[disabled]{background:0 0;border-color:#000;color:rgba(0,0,0,.25)}.zk-btn-background-ghost.zk-btn-primary{border-color:#000;color:#000;text-shadow:none}.zk-btn-background-ghost.zk-btn-primary>a:only-child{color:currentcolor}.zk-btn-background-ghost.zk-btn-primary>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-background-ghost.zk-btn-primary:hover{border-color:#0d0c0c;color:#0d0c0c}.zk-btn-background-ghost.zk-btn-primary:hover>a:only-child{color:currentcolor}.zk-btn-background-ghost.zk-btn-primary:hover>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-background-ghost.zk-btn-primary[disabled],.zk-btn-background-ghost.zk-btn-primary[disabled]:active,.zk-btn-background-ghost.zk-btn-primary[disabled]:focus,.zk-btn-background-ghost.zk-btn-primary[disabled]:hover{background:0 0;border-color:#b2b2b2;box-shadow:none;color:#b2b2b2;text-shadow:none}.zk-btn-background-ghost.zk-btn-primary[disabled]:active>a:only-child,.zk-btn-background-ghost.zk-btn-primary[disabled]:focus>a:only-child,.zk-btn-background-ghost.zk-btn-primary[disabled]:hover>a:only-child,.zk-btn-background-ghost.zk-btn-primary[disabled]>a:only-child{color:currentcolor}.zk-btn-background-ghost.zk-btn-primary[disabled]:active>a:only-child:after,.zk-btn-background-ghost.zk-btn-primary[disabled]:focus>a:only-child:after,.zk-btn-background-ghost.zk-btn-primary[disabled]:hover>a:only-child:after,.zk-btn-background-ghost.zk-btn-primary[disabled]>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-background-ghost.zk-btn-danger[disabled]:active{background:0 0;border-color:#b2b2b2;box-shadow:none;color:#b2b2b2;text-shadow:none}.zk-btn-background-ghost.zk-btn-danger[disabled]:active>a:only-child{color:currentcolor}.zk-btn-background-ghost.zk-btn-danger[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-background-ghost.zk-btn-dangerous[disabled]:active{background:0 0;border-color:#b2b2b2;box-shadow:none;color:#b2b2b2;text-shadow:none}.zk-btn-background-ghost.zk-btn-dangerous[disabled]:active>a:only-child{color:currentcolor}.zk-btn-background-ghost.zk-btn-dangerous[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn-background-ghost.zk-btn-dangerous.zk-btn-link[disabled]:active{background:0 0;border-color:#b2b2b2;box-shadow:none;color:#b2b2b2;text-shadow:none}.zk-btn-background-ghost.zk-btn-dangerous.zk-btn-link[disabled]:active>a:only-child{color:currentcolor}.zk-btn-background-ghost.zk-btn-dangerous.zk-btn-link[disabled]:active>a:only-child:after{background:0 0;bottom:0;content:"";left:0;position:absolute;right:0;top:0}.zk-btn:empty{content:"\a0";display:inline-block;visibility:hidden;width:0}a.zk-btn{line-height:46px;padding-top:.01px!important}/*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/calendar/style/index.less ***!
  \*************************************************************************************************************************************************************************************************************************************************************//*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/radio/style/index.less ***!
  \**********************************************************************************************************************************************************************************************************************************************************/.zk-radio-button-wrapper-checked:not(.zk-radio-button-wrapper-disabled):active{border-color:var(--zk-primary-7);color:var(--zk-primary-7)}.zk-radio-button-wrapper-checked:not(.zk-radio-button-wrapper-disabled):active:before{background-color:var(--zk-primary-7)}.zk-radio-group-solid .zk-radio-button-wrapper-checked:not(.zk-radio-button-wrapper-disabled):active{background:var(--zk-primary-7);border-color:var(--zk-primary-7);color:#fff}@keyframes antRadioEffect{0%{opacity:.5;transform:scale(1)}to{opacity:0;transform:scale(1.6)}}/*!****************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/date-picker/style/index.less ***!
  \****************************************************************************************************************************************************************************************************************************************************************/.zk-picker-input>input:-moz-placeholder-shown{text-overflow:ellipsis}.zk-picker-input>input:placeholder-shown{text-overflow:ellipsis}.zk-picker-range .zk-picker-active-bar{background:var(--zk-primary-color);bottom:-1px;height:2px;margin-left:15px;opacity:0;pointer-events:none;transition:all .3s ease-out}.zk-picker-range.zk-picker-focused .zk-picker-active-bar{opacity:1}.zk-picker-range.zk-picker-small .zk-picker-active-bar{margin-left:7px}.zk-picker-dropdown{box-sizing:border-box;color:rgba(0,0,0,.85);font-feature-settings:"tnum";font-size:16px;font-variant:tabular-nums;line-height:1.4;list-style:none;margin:0;padding:0;position:absolute;z-index:1050}.zk-picker-dropdown-hidden{display:none}.zk-picker-dropdown-placement-bottomLeft .zk-picker-range-arrow{display:block;top:1.66666667px;transform:rotate(-45deg)}.zk-picker-dropdown-placement-topLeft .zk-picker-range-arrow{bottom:1.66666667px;display:block;transform:rotate(135deg)}.zk-picker-dropdown.zk-slide-up-appear.zk-slide-up-appear-active.zk-picker-dropdown-placement-topLeft,.zk-picker-dropdown.zk-slide-up-appear.zk-slide-up-appear-active.zk-picker-dropdown-placement-topRight,.zk-picker-dropdown.zk-slide-up-enter.zk-slide-up-enter-active.zk-picker-dropdown-placement-topLeft,.zk-picker-dropdown.zk-slide-up-enter.zk-slide-up-enter-active.zk-picker-dropdown-placement-topRight{animation-name:antSlideDownIn}.zk-picker-dropdown.zk-slide-up-appear.zk-slide-up-appear-active.zk-picker-dropdown-placement-bottomLeft,.zk-picker-dropdown.zk-slide-up-appear.zk-slide-up-appear-active.zk-picker-dropdown-placement-bottomRight,.zk-picker-dropdown.zk-slide-up-enter.zk-slide-up-enter-active.zk-picker-dropdown-placement-bottomLeft,.zk-picker-dropdown.zk-slide-up-enter.zk-slide-up-enter-active.zk-picker-dropdown-placement-bottomRight{animation-name:antSlideUpIn}.zk-picker-dropdown.zk-slide-up-leave.zk-slide-up-leave-active.zk-picker-dropdown-placement-topLeft,.zk-picker-dropdown.zk-slide-up-leave.zk-slide-up-leave-active.zk-picker-dropdown-placement-topRight{animation-name:antSlideDownOut}.zk-picker-dropdown.zk-slide-up-leave.zk-slide-up-leave-active.zk-picker-dropdown-placement-bottomLeft,.zk-picker-dropdown.zk-slide-up-leave.zk-slide-up-leave-active.zk-picker-dropdown-placement-bottomRight{animation-name:antSlideUpOut}.zk-picker-dropdown-range{padding:6.66666667px 0}.zk-picker-dropdown-range-hidden{display:none}.zk-picker-dropdown .zk-picker-panel>.zk-picker-time-panel{padding-top:4px}.zk-picker-today-btn:active{color:var(--zk-primary-color-active)}.zk-picker-datetime-panel-active .zk-picker-date-panel,.zk-picker-datetime-panel-active .zk-picker-time-panel{opacity:.3}.zk-picker-datetime-panel-active .zk-picker-date-panel-active,.zk-picker-datetime-panel-active .zk-picker-time-panel-active{opacity:1}.zk-picker-time-panel-column-active{background:var(--zk-primary-color-active-deprecated-f-30)}.zk-picker-rtl.zk-picker-range .zk-picker-active-bar{margin-left:0;margin-right:15px}.zk-picker-rtl.zk-picker-range.zk-picker-small .zk-picker-active-bar{margin-right:7px}.zk-picker-dropdown-rtl .zk-picker-ranges{text-align:right}.zk-picker-dropdown-rtl .zk-picker-ranges .zk-picker-ok{float:left;margin-left:0;margin-right:8px}.zk-picker-dropdown-rtl .zk-picker-footer-extra{direction:rtl;text-align:right}/*!********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/tag/style/index.less ***!
  \********************************************************************************************************************************************************************************************************************************************************/.zk-tag-has-color{border-color:transparent}.zk-tag-has-color,.zk-tag-has-color .anticon-close,.zk-tag-has-color .anticon-close:hover,.zk-tag-has-color a,.zk-tag-has-color a:hover{color:#fff}.zk-tag-checkable:active{color:#fff}.zk-tag-checkable:active{background-color:var(--zk-primary-7)}/*!*********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/card/style/index.less ***!
  \*********************************************************************************************************************************************************************************************************************************************************/@keyframes card-loading{0%,to{background-position:0 50%}50%{background-position:100% 50%}}/*!*********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/tabs/style/index.less ***!
  \*********************************************************************************************************************************************************************************************************************************************************/.zk-tabs-dropdown-rtl{direction:rtl}.zk-tabs-dropdown-rtl .zk-tabs-dropdown-menu-item{text-align:right}.zk-tabs-bottom>.zk-tabs-nav .zk-tabs-ink-bar-animated,.zk-tabs-bottom>div>.zk-tabs-nav .zk-tabs-ink-bar-animated,.zk-tabs-top>.zk-tabs-nav .zk-tabs-ink-bar-animated,.zk-tabs-top>div>.zk-tabs-nav .zk-tabs-ink-bar-animated{transition:width .3s,left .3s,right .3s}.zk-tabs-left>.zk-tabs-nav .zk-tabs-ink-bar-animated,.zk-tabs-left>div>.zk-tabs-nav .zk-tabs-ink-bar-animated,.zk-tabs-right>.zk-tabs-nav .zk-tabs-ink-bar-animated,.zk-tabs-right>div>.zk-tabs-nav .zk-tabs-ink-bar-animated{transition:height .3s,top .3s}.zk-tabs-dropdown{box-sizing:border-box;color:rgba(0,0,0,.85);display:block;font-feature-settings:"tnum";font-size:16px;font-variant:tabular-nums;left:-9999px;line-height:1.4;list-style:none;margin:0;padding:0;position:absolute;top:-9999px;z-index:1050}.zk-tabs-dropdown-hidden{display:none}.zk-tabs-dropdown-menu{background-clip:padding-box;background-color:#fff;border-radius:4px;box-shadow:0 3px 6px -4px rgba(0,0,0,.12),0 6px 16px 0 rgba(0,0,0,.08),0 9px 28px 8px rgba(0,0,0,.05);list-style-type:none;margin:0;max-height:200px;outline:0;overflow-x:hidden;overflow-y:auto;padding:0;text-align:left}.zk-tabs-dropdown-menu-item{align-items:center;color:rgba(0,0,0,.85);cursor:pointer;display:flex;font-size:16px;font-weight:400;line-height:54px;margin:0;min-width:120px;overflow:hidden;padding:0 16px;text-overflow:ellipsis;transition:all .3s;white-space:nowrap}.zk-tabs-dropdown-menu-item>span{flex:1;white-space:nowrap}.zk-tabs-dropdown-menu-item-remove{background:0 0;border:0;color:rgba(0,0,0,.45);cursor:pointer;flex:none;font-size:12px;margin-left:12px}.zk-tabs-dropdown-menu-item-remove:hover{color:var(--zk-primary-5)}.zk-tabs-dropdown-menu-item:hover{background:#f5f5f5}.zk-tabs-dropdown-menu-item-disabled,.zk-tabs-dropdown-menu-item-disabled:hover{background:0 0;color:rgba(0,0,0,.25);cursor:not-allowed}.zk-tabs-card>.zk-tabs-nav .zk-tabs-tab-active,.zk-tabs-card>div>.zk-tabs-nav .zk-tabs-tab-active{background:#fff;color:var(--zk-primary-color)}.zk-tabs-card.zk-tabs-top>.zk-tabs-nav .zk-tabs-tab-active,.zk-tabs-card.zk-tabs-top>div>.zk-tabs-nav .zk-tabs-tab-active{border-bottom-color:#fff}.zk-tabs-card.zk-tabs-bottom>.zk-tabs-nav .zk-tabs-tab-active,.zk-tabs-card.zk-tabs-bottom>div>.zk-tabs-nav .zk-tabs-tab-active{border-top-color:#fff}.zk-tabs-card.zk-tabs-left>.zk-tabs-nav .zk-tabs-tab-active,.zk-tabs-card.zk-tabs-left>div>.zk-tabs-nav .zk-tabs-tab-active{border-right-color:#fff}.zk-tabs-card.zk-tabs-right>.zk-tabs-nav .zk-tabs-tab-active,.zk-tabs-card.zk-tabs-right>div>.zk-tabs-nav .zk-tabs-tab-active{border-left-color:#fff}.zk-tabs>.zk-tabs-nav .zk-tabs-nav-add:active,.zk-tabs>div>.zk-tabs-nav .zk-tabs-nav-add:active{color:var(--zk-primary-7)}.zk-tabs-tab-btn:active,.zk-tabs-tab-remove:active{color:var(--zk-primary-7)}.zk-tabs-tab.zk-tabs-tab-active .zk-tabs-tab-btn{color:var(--zk-primary-color);text-shadow:0 0 .25px currentcolor}.zk-tabs-tab.zk-tabs-tab-disabled .zk-tabs-tab-btn:active,.zk-tabs-tab.zk-tabs-tab-disabled .zk-tabs-tab-remove:active{color:rgba(0,0,0,.25)}.zk-tabs-content-animated{transition:margin .3s}/*!*********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/grid/style/index.less ***!
  \*********************************************************************************************************************************************************************************************************************************************************//*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/carousel/style/index.less ***!
  \*************************************************************************************************************************************************************************************************************************************************************/.zk-carousel{box-sizing:border-box;color:rgba(0,0,0,.85);font-feature-settings:"tnum";font-size:16px;font-variant:tabular-nums;line-height:1.4;list-style:none;margin:0;padding:0}.zk-carousel .slick-slider{box-sizing:border-box;display:block;position:relative;touch-action:pan-y;-webkit-touch-callout:none;-webkit-tap-highlight-color:transparent}.zk-carousel .slick-list{display:block;margin:0;overflow:hidden;padding:0;position:relative}.zk-carousel .slick-list:focus{outline:0}.zk-carousel .slick-list.dragging{cursor:pointer}.zk-carousel .slick-list .slick-slide{pointer-events:none}.zk-carousel .slick-list .slick-slide input.zk-checkbox-input,.zk-carousel .slick-list .slick-slide input.zk-radio-input{visibility:hidden}.zk-carousel .slick-list .slick-slide.slick-active{pointer-events:auto}.zk-carousel .slick-list .slick-slide.slick-active input.zk-checkbox-input,.zk-carousel .slick-list .slick-slide.slick-active input.zk-radio-input{visibility:visible}.zk-carousel .slick-list .slick-slide>div>div{vertical-align:bottom}.zk-carousel .slick-slider .slick-list,.zk-carousel .slick-slider .slick-track{touch-action:pan-y;transform:translateZ(0)}.zk-carousel .slick-track{display:block;left:0;position:relative;top:0}.zk-carousel .slick-track:after,.zk-carousel .slick-track:before{content:"";display:table}.zk-carousel .slick-track:after{clear:both}.slick-loading .zk-carousel .slick-track{visibility:hidden}.zk-carousel .slick-slide{display:none;float:left;height:100%;min-height:1px}.zk-carousel .slick-slide img{display:block}.zk-carousel .slick-slide.slick-loading img{display:none}.zk-carousel .slick-slide.dragging img{pointer-events:none}.zk-carousel .slick-initialized .slick-slide{display:block}.zk-carousel .slick-loading .slick-slide{visibility:hidden}.zk-carousel .slick-vertical .slick-slide{display:block;height:auto}.zk-carousel .slick-arrow.slick-hidden{display:none}.zk-carousel .slick-next,.zk-carousel .slick-prev{border:0;cursor:pointer;display:block;font-size:0;height:20px;line-height:0;margin-top:-10px;padding:0;position:absolute;top:50%;width:20px}.zk-carousel .slick-next,.zk-carousel .slick-next:focus,.zk-carousel .slick-next:hover,.zk-carousel .slick-prev,.zk-carousel .slick-prev:focus,.zk-carousel .slick-prev:hover{background:0 0;color:transparent;outline:0}.zk-carousel .slick-next:focus:before,.zk-carousel .slick-next:hover:before,.zk-carousel .slick-prev:focus:before,.zk-carousel .slick-prev:hover:before{opacity:1}.zk-carousel .slick-next.slick-disabled:before,.zk-carousel .slick-prev.slick-disabled:before{opacity:.25}.zk-carousel .slick-prev{left:-25px}.zk-carousel .slick-prev:before{content:"←"}.zk-carousel .slick-next{right:-25px}.zk-carousel .slick-next:before{content:"→"}.zk-carousel .slick-dots{bottom:0;display:flex!important;justify-content:center;left:0;list-style:none;margin-left:15%;margin-right:15%;padding-left:0;position:absolute;right:0;z-index:15}.zk-carousel .slick-dots-bottom{bottom:12px}.zk-carousel .slick-dots-top{bottom:auto;top:12px}.zk-carousel .slick-dots li{box-sizing:content-box;display:inline-block;flex:0 1 auto;height:3px;margin:0 3px;padding:0;position:relative;text-align:center;text-indent:-999px;transition:all .5s;vertical-align:top;width:16px}.zk-carousel .slick-dots li button{background:#fff;border:0;border-radius:1px;color:transparent;cursor:pointer;display:block;font-size:0;height:3px;opacity:.3;outline:0;padding:0;transition:all .5s;width:100%}.zk-carousel .slick-dots li button:focus,.zk-carousel .slick-dots li button:hover{opacity:.75}.zk-carousel .slick-dots li.slick-active{width:24px}.zk-carousel .slick-dots li.slick-active button{background:#fff;opacity:1}.zk-carousel .slick-dots li.slick-active:focus,.zk-carousel .slick-dots li.slick-active:hover{opacity:1}.zk-carousel-vertical .slick-dots{bottom:auto;flex-direction:column;height:auto;margin:0;top:50%;transform:translateY(-50%);width:3px}.zk-carousel-vertical .slick-dots-left{left:12px;right:auto}.zk-carousel-vertical .slick-dots-right{left:auto;right:12px}.zk-carousel-vertical .slick-dots li{height:16px;margin:4px 2px;vertical-align:baseline;width:3px}.zk-carousel-vertical .slick-dots li button{height:16px;width:3px}.zk-carousel-vertical .slick-dots li.slick-active,.zk-carousel-vertical .slick-dots li.slick-active button{height:24px;width:3px}.zk-carousel-rtl{direction:rtl}.zk-carousel-rtl .zk-carousel .slick-track{left:auto;right:0}.zk-carousel-rtl .zk-carousel .slick-prev{left:auto;right:-25px}.zk-carousel-rtl .zk-carousel .slick-prev:before{content:"→"}.zk-carousel-rtl .zk-carousel .slick-next{left:-25px;right:auto}.zk-carousel-rtl .zk-carousel .slick-next:before{content:"←"}.zk-carousel-rtl.zk-carousel .slick-dots{flex-direction:row-reverse}.zk-carousel-rtl.zk-carousel-vertical .slick-dots{flex-direction:column}/*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/cascader/style/index.less ***!
  \*************************************************************************************************************************************************************************************************************************************************************/.zk-cascader-menu-item-active:not(.zk-cascader-menu-item-disabled),.zk-cascader-menu-item-active:not(.zk-cascader-menu-item-disabled):hover{background-color:var(--zk-primary-1);font-weight:400}/*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/checkbox/style/index.less ***!
  \*************************************************************************************************************************************************************************************************************************************************************//*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/collapse/style/index.less ***!
  \*************************************************************************************************************************************************************************************************************************************************************/.zk-collapse{background-color:#fafafa;border:1px solid #bdbfbf;border-bottom:0;border-radius:4px;box-sizing:border-box;color:rgba(0,0,0,.85);font-feature-settings:"tnum";font-size:16px;font-variant:tabular-nums;line-height:1.4;list-style:none;margin:0;padding:0}.zk-collapse>.zk-collapse-item{border-bottom:1px solid #bdbfbf}.zk-collapse>.zk-collapse-item:last-child,.zk-collapse>.zk-collapse-item:last-child>.zk-collapse-header{border-radius:0 0 4px 4px}.zk-collapse>.zk-collapse-item>.zk-collapse-header{align-items:flex-start;color:rgba(0,0,0,.85);cursor:pointer;display:flex;flex-wrap:nowrap;line-height:1.4;padding:12px 16px;position:relative;transition:all .3s,visibility 0s}.zk-collapse>.zk-collapse-item>.zk-collapse-header .zk-collapse-arrow{display:inline-block;font-size:12px;margin-right:12px;vertical-align:-1px}.zk-collapse>.zk-collapse-item>.zk-collapse-header .zk-collapse-arrow svg{transition:transform .24s}.zk-collapse>.zk-collapse-item>.zk-collapse-header .zk-collapse-extra{margin-left:auto}.zk-collapse>.zk-collapse-item>.zk-collapse-header:focus{outline:0}.zk-collapse>.zk-collapse-item .zk-collapse-header-collapsible-only{cursor:default}.zk-collapse>.zk-collapse-item .zk-collapse-header-collapsible-only .zk-collapse-header-text{cursor:pointer}.zk-collapse>.zk-collapse-item.zk-collapse-no-arrow>.zk-collapse-header{padding-left:12px}.zk-collapse-icon-position-right>.zk-collapse-item>.zk-collapse-header{padding:12px 40px 12px 16px;position:relative}.zk-collapse-icon-position-right>.zk-collapse-item>.zk-collapse-header .zk-collapse-arrow{left:auto;margin:0;position:absolute;right:16px;top:50%;transform:translateY(-50%)}.zk-collapse-content{background-color:#fff;border-top:1px solid #bdbfbf;color:rgba(0,0,0,.85)}.zk-collapse-content>.zk-collapse-content-box{padding:16px}.zk-collapse-content-hidden{display:none}.zk-collapse-item:last-child>.zk-collapse-content{border-radius:0 0 4px 4px}.zk-collapse-borderless{background-color:#fafafa;border:0}.zk-collapse-borderless>.zk-collapse-item{border-bottom:1px solid #bdbfbf}.zk-collapse-borderless>.zk-collapse-item:last-child,.zk-collapse-borderless>.zk-collapse-item:last-child .zk-collapse-header{border-radius:0}.zk-collapse-borderless>.zk-collapse-item>.zk-collapse-content{background-color:transparent;border-top:0}.zk-collapse-borderless>.zk-collapse-item>.zk-collapse-content>.zk-collapse-content-box{padding-top:4px}.zk-collapse-ghost{background-color:transparent;border:0}.zk-collapse-ghost>.zk-collapse-item{border-bottom:0}.zk-collapse-ghost>.zk-collapse-item>.zk-collapse-content{background-color:transparent;border-top:0}.zk-collapse-ghost>.zk-collapse-item>.zk-collapse-content>.zk-collapse-content-box{padding-bottom:12px;padding-top:12px}.zk-collapse .zk-collapse-item-disabled>.zk-collapse-header,.zk-collapse .zk-collapse-item-disabled>.zk-collapse-header>.arrow{color:rgba(0,0,0,.25);cursor:not-allowed}.zk-collapse-rtl{direction:rtl}.zk-collapse-rtl .zk-collapse>.zk-collapse-item>.zk-collapse-header{padding:12px 40px 12px 16px}.zk-collapse-rtl.zk-collapse>.zk-collapse-item>.zk-collapse-header .zk-collapse-arrow{margin-left:12px;margin-right:0}.zk-collapse-rtl.zk-collapse>.zk-collapse-item>.zk-collapse-header .zk-collapse-arrow svg{transform:rotate(180deg)}.zk-collapse-rtl.zk-collapse>.zk-collapse-item>.zk-collapse-header .zk-collapse-extra{margin-left:0;margin-right:auto}.zk-collapse-rtl.zk-collapse>.zk-collapse-item.zk-collapse-no-arrow>.zk-collapse-header{padding-left:0;padding-right:12px}/*!************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/comment/style/index.less ***!
  \************************************************************************************************************************************************************************************************************************************************************//*!********************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/config-provider/style/index.less ***!
  \********************************************************************************************************************************************************************************************************************************************************************//*!*****************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/descriptions/style/index.less ***!
  \*****************************************************************************************************************************************************************************************************************************************************************//*!************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/divider/style/index.less ***!
  \************************************************************************************************************************************************************************************************************************************************************//*!***********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/drawer/style/index.less ***!
  \***********************************************************************************************************************************************************************************************************************************************************/.zk-drawer-left.zk-drawer-open,.zk-drawer-right.zk-drawer-open{transition:transform .3s cubic-bezier(.23, 1, .32, 1);width:100%}.zk-drawer-left.zk-drawer-open .zk-drawer-content-wrapper{box-shadow:6px 0 16px -8px rgba(0,0,0,.08),9px 0 28px 0 rgba(0,0,0,.05),12px 0 48px 16px rgba(0,0,0,.03)}.zk-drawer-right.zk-drawer-open .zk-drawer-content-wrapper{box-shadow:-6px 0 16px -8px rgba(0,0,0,.08),-9px 0 28px 0 rgba(0,0,0,.05),-12px 0 48px 16px rgba(0,0,0,.03)}.zk-drawer-right.zk-drawer-open.no-mask{right:1px;transform:translateX(1px)}.zk-drawer-bottom.zk-drawer-open,.zk-drawer-top.zk-drawer-open{height:100%;transition:transform .3s cubic-bezier(.23, 1, .32, 1)}.zk-drawer-top.zk-drawer-open .zk-drawer-content-wrapper{box-shadow:0 6px 16px -8px rgba(0,0,0,.08),0 9px 28px 0 rgba(0,0,0,.05),0 12px 48px 16px rgba(0,0,0,.03)}.zk-drawer-bottom.zk-drawer-open .zk-drawer-content-wrapper{box-shadow:0 -6px 16px -8px rgba(0,0,0,.08),0 -9px 28px 0 rgba(0,0,0,.05),0 -12px 48px 16px rgba(0,0,0,.03)}.zk-drawer-bottom.zk-drawer-open.no-mask{bottom:1px;transform:translateY(1px)}.zk-drawer.zk-drawer-open .zk-drawer-mask{animation:antdDrawerFadeIn .3s cubic-bezier(.23,1,.32,1);height:100%;opacity:1;pointer-events:auto;transition:none}@keyframes antdDrawerFadeIn{0%{opacity:0}to{opacity:1}}/*!*********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/form/style/index.less ***!
  \*********************************************************************************************************************************************************************************************************************************************************/.zk-form-inline .zk-form-item .zk-form-item-has-feedback{display:inline-block}.zk-form-item-has-feedback .zk-input{padding-right:24px}.zk-form-item-has-feedback .zk-input-affix-wrapper .zk-input-suffix{padding-right:18px}.zk-form-item-has-feedback .zk-input-search:not(.zk-input-search-enter-button) .zk-input-suffix{right:28px}.zk-form-item-has-feedback .zk-switch{margin:2px 0 4px}.zk-form-item-has-feedback :not(.zk-input-group-addon)>.zk-select .zk-select-arrow,.zk-form-item-has-feedback :not(.zk-input-group-addon)>.zk-select .zk-select-clear,.zk-form-item-has-feedback :not(.zk-input-number-group-addon)>.zk-select .zk-select-arrow,.zk-form-item-has-feedback :not(.zk-input-number-group-addon)>.zk-select .zk-select-clear,.zk-form-item-has-feedback>.zk-select .zk-select-arrow,.zk-form-item-has-feedback>.zk-select .zk-select-clear{right:32px}.zk-form-item-has-feedback :not(.zk-input-group-addon)>.zk-select .zk-select-selection-selected-value,.zk-form-item-has-feedback :not(.zk-input-number-group-addon)>.zk-select .zk-select-selection-selected-value,.zk-form-item-has-feedback>.zk-select .zk-select-selection-selected-value{padding-right:42px}.zk-form-item-has-feedback .zk-cascader-picker-arrow{margin-right:19px}.zk-form-item-has-feedback .zk-cascader-picker-clear{right:32px}.zk-form-item-has-feedback .zk-picker,.zk-form-item-has-feedback .zk-picker-large{padding-right:35.8px}.zk-form-item-has-feedback .zk-picker-small{padding-right:27.8px}.zk-form-item-has-feedback.zk-form-item-has-error .zk-form-item-children-icon,.zk-form-item-has-feedback.zk-form-item-has-success .zk-form-item-children-icon,.zk-form-item-has-feedback.zk-form-item-has-warning .zk-form-item-children-icon,.zk-form-item-has-feedback.zk-form-item-is-validating .zk-form-item-children-icon{animation:zoomIn .3s cubic-bezier(.12,.4,.29,1.46);font-size:16px;height:20px;line-height:20px;margin-top:-10px;pointer-events:none;position:absolute;right:0;text-align:center;top:50%;visibility:visible;width:56px;z-index:1}.zk-form-item-has-success.zk-form-item-has-feedback .zk-form-item-children-icon{animation-name:diffZoomIn1!important;color:var(--zk-success-color)}.zk-form-item-has-warning .zk-form-item-split{color:var(--zk-warning-color)}.zk-form-item-has-warning :not(.zk-input-affix-wrapper-disabled):not(.zk-input-affix-wrapper-borderless).zk-input-affix-wrapper,.zk-form-item-has-warning :not(.zk-input-affix-wrapper-disabled):not(.zk-input-affix-wrapper-borderless).zk-input-affix-wrapper:hover,.zk-form-item-has-warning :not(.zk-input-disabled):not(.zk-input-borderless).zk-input,.zk-form-item-has-warning :not(.zk-input-disabled):not(.zk-input-borderless).zk-input:hover,.zk-form-item-has-warning :not(.zk-input-number-affix-wrapper-disabled):not(.zk-input-number-affix-wrapper-borderless).zk-input-number-affix-wrapper,.zk-form-item-has-warning :not(.zk-input-number-affix-wrapper-disabled):not(.zk-input-number-affix-wrapper-borderless).zk-input-number-affix-wrapper:hover{background-color:#fff;border-color:var(--zk-warning-color)}.zk-form-item-has-warning .zk-calendar-picker-open .zk-calendar-picker-input,.zk-form-item-has-warning :not(.zk-input-affix-wrapper-disabled):not(.zk-input-affix-wrapper-borderless).zk-input-affix-wrapper-focused,.zk-form-item-has-warning :not(.zk-input-affix-wrapper-disabled):not(.zk-input-affix-wrapper-borderless).zk-input-affix-wrapper:focus,.zk-form-item-has-warning :not(.zk-input-disabled):not(.zk-input-borderless).zk-input-focused,.zk-form-item-has-warning :not(.zk-input-disabled):not(.zk-input-borderless).zk-input:focus,.zk-form-item-has-warning :not(.zk-input-number-affix-wrapper-disabled):not(.zk-input-number-affix-wrapper-borderless).zk-input-number-affix-wrapper-focused,.zk-form-item-has-warning :not(.zk-input-number-affix-wrapper-disabled):not(.zk-input-number-affix-wrapper-borderless).zk-input-number-affix-wrapper:focus{border-color:var(--zk-warning-color-hover);border-right-width:1px!important;outline:0}.zk-form-item-has-warning .zk-input-number-prefix,.zk-form-item-has-warning .zk-input-prefix{color:var(--zk-warning-color)}.zk-form-item-has-warning :not(.zk-input-group-addon-disabled).zk-input-group-addon,.zk-form-item-has-warning :not(.zk-input-number-group-addon-disabled).zk-input-number-group-addon{border-color:var(--zk-warning-color);color:var(--zk-warning-color)}.zk-form-item-has-warning .has-feedback{color:var(--zk-warning-color)}.zk-form-item-has-warning.zk-form-item-has-feedback .zk-form-item-children-icon{animation-name:diffZoomIn3!important;color:var(--zk-warning-color)}.zk-form-item-has-warning .zk-select:not(.zk-select-disabled):not(.zk-select-customize-input) .zk-select-selector{background-color:#fff;border-color:var(--zk-warning-color)!important}.zk-form-item-has-warning .zk-select:not(.zk-select-disabled):not(.zk-select-customize-input).zk-select-focused .zk-select-selector,.zk-form-item-has-warning .zk-select:not(.zk-select-disabled):not(.zk-select-customize-input).zk-select-open .zk-select-selector{border-color:var(--zk-warning-color-hover);border-right-width:1px!important;outline:0}.zk-form-item-has-warning .zk-input-number,.zk-form-item-has-warning .zk-picker{background-color:#fff;border-color:var(--zk-warning-color)}.zk-form-item-has-warning .zk-input-number-focused,.zk-form-item-has-warning .zk-input-number:focus,.zk-form-item-has-warning .zk-picker-focused,.zk-form-item-has-warning .zk-picker:focus{border-color:var(--zk-warning-color-hover);border-right-width:1px!important;outline:0}.zk-form-item-has-warning .zk-input-number:not([disabled]):hover,.zk-form-item-has-warning .zk-picker:not([disabled]):hover{background-color:#fff;border-color:var(--zk-warning-color)}.zk-form-item-has-warning .zk-cascader-picker:focus .zk-cascader-input{border-color:var(--zk-warning-color-hover);border-right-width:1px!important;outline:0}.zk-form-item-has-error .zk-form-item-split{color:var(--zk-error-color)}.zk-form-item-has-error :not(.zk-input-affix-wrapper-disabled):not(.zk-input-affix-wrapper-borderless).zk-input-affix-wrapper,.zk-form-item-has-error :not(.zk-input-affix-wrapper-disabled):not(.zk-input-affix-wrapper-borderless).zk-input-affix-wrapper:hover,.zk-form-item-has-error :not(.zk-input-disabled):not(.zk-input-borderless).zk-input,.zk-form-item-has-error :not(.zk-input-disabled):not(.zk-input-borderless).zk-input:hover,.zk-form-item-has-error :not(.zk-input-number-affix-wrapper-disabled):not(.zk-input-number-affix-wrapper-borderless).zk-input-number-affix-wrapper,.zk-form-item-has-error :not(.zk-input-number-affix-wrapper-disabled):not(.zk-input-number-affix-wrapper-borderless).zk-input-number-affix-wrapper:hover{background-color:#ffece8;border-color:var(--zk-error-color)}.zk-form-item-has-error .zk-calendar-picker-open .zk-calendar-picker-input,.zk-form-item-has-error :not(.zk-input-affix-wrapper-disabled):not(.zk-input-affix-wrapper-borderless).zk-input-affix-wrapper-focused,.zk-form-item-has-error :not(.zk-input-affix-wrapper-disabled):not(.zk-input-affix-wrapper-borderless).zk-input-affix-wrapper:focus,.zk-form-item-has-error :not(.zk-input-disabled):not(.zk-input-borderless).zk-input-focused,.zk-form-item-has-error :not(.zk-input-disabled):not(.zk-input-borderless).zk-input:focus,.zk-form-item-has-error :not(.zk-input-number-affix-wrapper-disabled):not(.zk-input-number-affix-wrapper-borderless).zk-input-number-affix-wrapper-focused,.zk-form-item-has-error :not(.zk-input-number-affix-wrapper-disabled):not(.zk-input-number-affix-wrapper-borderless).zk-input-number-affix-wrapper:focus{border-color:var(--zk-error-color-hover);border-right-width:1px!important;outline:0}.zk-form-item-has-error .zk-input-number-prefix,.zk-form-item-has-error .zk-input-prefix{color:var(--zk-error-color)}.zk-form-item-has-error :not(.zk-input-group-addon-disabled).zk-input-group-addon,.zk-form-item-has-error :not(.zk-input-number-group-addon-disabled).zk-input-number-group-addon{border-color:var(--zk-error-color);color:var(--zk-error-color)}.zk-form-item-has-error .has-feedback{color:var(--zk-error-color)}.zk-form-item-has-error.zk-form-item-has-feedback .zk-form-item-children-icon{animation-name:diffZoomIn2!important;color:var(--zk-error-color)}.zk-form-item-has-error .zk-select:not(.zk-select-disabled):not(.zk-select-customize-input) .zk-select-selector{background-color:#ffece8;border-color:var(--zk-error-color)!important}.zk-form-item-has-error .zk-select:not(.zk-select-disabled):not(.zk-select-customize-input).zk-select-focused .zk-select-selector,.zk-form-item-has-error .zk-select:not(.zk-select-disabled):not(.zk-select-customize-input).zk-select-open .zk-select-selector{border-color:var(--zk-error-color-hover);border-right-width:1px!important;outline:0}.zk-form-item-has-error .zk-input-group-addon .zk-select.zk-select-single:not(.zk-select-customize-input) .zk-select-selector,.zk-form-item-has-error .zk-input-number-group-addon .zk-select.zk-select-single:not(.zk-select-customize-input) .zk-select-selector{background-color:inherit;border:0;box-shadow:none}.zk-form-item-has-error .zk-input-placeholder,.zk-form-item-has-error .zk-picker-placeholder,.zk-form-item-has-error .zk-select-selection-placeholder{color:var(--zk-error-color)}.zk-form-item-has-error .zk-select.zk-select-auto-complete .zk-input:focus{border-color:var(--zk-error-color)}.zk-form-item-has-error .zk-input-number,.zk-form-item-has-error .zk-picker{background-color:#ffece8;border-color:var(--zk-error-color)}.zk-form-item-has-error .zk-input-number-focused,.zk-form-item-has-error .zk-input-number:focus,.zk-form-item-has-error .zk-picker-focused,.zk-form-item-has-error .zk-picker:focus{border-color:var(--zk-error-color-hover);border-right-width:1px!important;outline:0}.zk-form-item-has-error .zk-input-number:not([disabled]):hover,.zk-form-item-has-error .zk-mention-wrapper .zk-mention-editor,.zk-form-item-has-error .zk-mention-wrapper .zk-mention-editor:not([disabled]):hover,.zk-form-item-has-error .zk-picker:not([disabled]):hover{background-color:#ffece8;border-color:var(--zk-error-color)}.zk-form-item-has-error .zk-mention-wrapper .zk-mention-editor:not([disabled]):focus,.zk-form-item-has-error .zk-mention-wrapper.zk-mention-active:not([disabled]) .zk-mention-editor{border-color:var(--zk-error-color-hover);border-right-width:1px!important;outline:0}.zk-form-item-has-error .zk-cascader-picker:hover .zk-cascader-picker-label:hover+.zk-cascader-input.zk-input{border-color:var(--zk-error-color)}.zk-form-item-has-error .zk-cascader-picker:focus .zk-cascader-input{background-color:#ffece8;border-color:var(--zk-error-color-hover);border-right-width:1px!important;outline:0}.zk-form-item-has-error .zk-transfer-list{border-color:var(--zk-error-color)}.zk-form-item-has-error .zk-transfer-list-search:not([disabled]){border-color:#bdbfbf}.zk-form-item-has-error .zk-transfer-list-search:not([disabled]):hover{border-color:#24292b;border-right-width:1px!important}.zk-form-item-has-error .zk-transfer-list-search:not([disabled]):focus{border-color:var(--zk-primary-color-hover);border-right-width:1px!important;outline:0}.zk-form-item-has-error .zk-radio-button-wrapper{border-color:var(--zk-error-color)!important}.zk-form-item-has-error .zk-radio-button-wrapper:not(:first-child):before{background-color:var(--zk-error-color)}.zk-form-item-has-error .zk-mentions{border-color:var(--zk-error-color)!important}.zk-form-item-has-error .zk-mentions-focused,.zk-form-item-has-error .zk-mentions:focus{border-color:var(--zk-error-color-hover);border-right-width:1px!important;outline:0}.zk-form-item-is-validating.zk-form-item-has-feedback .zk-form-item-children-icon{color:var(--zk-primary-color);display:inline-block}.zk-form-item-label>label .zk-form-item-tooltip{color:rgba(0,0,0,.45);cursor:help;margin-inline-start:4px;writing-mode:horizontal-tb}.zk-show-help{transition:height .3s linear,min-height .3s linear,margin-bottom .3s cubic-bezier(.645, .045, .355, 1),opacity .3s cubic-bezier(.645, .045, .355, 1)}.zk-show-help-leave{min-height:12px}.zk-show-help-leave-active{min-height:0}.zk-show-help-item{overflow:hidden;transition:height .3s cubic-bezier(.645, .045, .355, 1),opacity .3s cubic-bezier(.645, .045, .355, 1),transform .3s cubic-bezier(.645, .045, .355, 1)!important}.zk-show-help-item-appear,.zk-show-help-item-enter{opacity:0;transform:translateY(-5px)}.zk-show-help-item-appear-active,.zk-show-help-item-enter-active{opacity:1;transform:translateY(0)}.zk-show-help-item-leave-active{transform:translateY(-5px)}@keyframes diffZoomIn1{0%{opacity:0;transform:scale(0)}to{opacity:1;transform:scale(1)}}@keyframes diffZoomIn2{0%{opacity:0;transform:scale(0)}to{opacity:1;transform:scale(1)}}@keyframes diffZoomIn3{0%{opacity:0;transform:scale(0)}to{opacity:1;transform:scale(1)}}.zk-form-rtl .zk-form-item-has-feedback .zk-input{padding-left:24px;padding-right:15px}.zk-form-rtl .zk-form-item-has-feedback .zk-input-affix-wrapper .zk-input-suffix{padding-left:18px;padding-right:15px}.zk-form-rtl .zk-form-item-has-feedback .zk-input-affix-wrapper .zk-input,.zk-form-rtl .zk-form-item-has-feedback .zk-input-number-affix-wrapper .zk-input-number{padding:0}.zk-form-rtl .zk-form-item-has-feedback .zk-input-search:not(.zk-input-search-enter-button) .zk-input-suffix{left:28px;right:auto}.zk-form-rtl .zk-form-item-has-feedback .zk-input-number{padding-left:18px}.zk-form-rtl .zk-form-item-has-feedback :not(.zk-input-group-addon)>.zk-select .zk-select-arrow,.zk-form-rtl .zk-form-item-has-feedback :not(.zk-input-group-addon)>.zk-select .zk-select-clear,.zk-form-rtl .zk-form-item-has-feedback :not(.zk-input-number-group-addon)>.zk-select .zk-select-arrow,.zk-form-rtl .zk-form-item-has-feedback :not(.zk-input-number-group-addon)>.zk-select .zk-select-clear,.zk-form-rtl .zk-form-item-has-feedback>.zk-select .zk-select-arrow,.zk-form-rtl .zk-form-item-has-feedback>.zk-select .zk-select-clear{left:32px;right:auto}.zk-form-rtl .zk-form-item-has-feedback :not(.zk-input-group-addon)>.zk-select .zk-select-selection-selected-value,.zk-form-rtl .zk-form-item-has-feedback :not(.zk-input-number-group-addon)>.zk-select .zk-select-selection-selected-value,.zk-form-rtl .zk-form-item-has-feedback>.zk-select .zk-select-selection-selected-value{padding-left:42px;padding-right:0}.zk-form-rtl .zk-form-item-has-feedback .zk-cascader-picker-arrow{margin-left:19px;margin-right:0}.zk-form-rtl .zk-form-item-has-feedback .zk-cascader-picker-clear{left:32px;right:auto}.zk-form-rtl .zk-form-item-has-feedback .zk-picker,.zk-form-rtl .zk-form-item-has-feedback .zk-picker-large{padding-left:35.8px;padding-right:15px}.zk-form-rtl .zk-form-item-has-feedback .zk-picker-small{padding-left:27.8px;padding-right:7px}.zk-form-rtl .zk-form-item-has-feedback.zk-form-item-has-error .zk-form-item-children-icon,.zk-form-rtl .zk-form-item-has-feedback.zk-form-item-has-success .zk-form-item-children-icon,.zk-form-rtl .zk-form-item-has-feedback.zk-form-item-has-warning .zk-form-item-children-icon,.zk-form-rtl .zk-form-item-has-feedback.zk-form-item-is-validating .zk-form-item-children-icon{left:0;right:auto}/*!*********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/icon/style/index.less ***!
  \*********************************************************************************************************************************************************************************************************************************************************//*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/image/style/index.less ***!
  \**********************************************************************************************************************************************************************************************************************************************************//*!*****************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/input-number/style/index.less ***!
  \*****************************************************************************************************************************************************************************************************************************************************************/.zk-input-number-affix-wrapper:-moz-placeholder-shown{text-overflow:ellipsis}.zk-input-number-affix-wrapper:placeholder-shown{text-overflow:ellipsis}.zk-input-number:-moz-placeholder-shown{text-overflow:ellipsis}.zk-input-number:placeholder-shown{text-overflow:ellipsis}.zk-input-number-group-addon .zk-select-open .zk-select-selector{color:var(--zk-primary-color)}.zk-input-number-handler:active{background:#f4f4f4}.zk-input-number-input:-moz-placeholder-shown{text-overflow:ellipsis}.zk-input-number-input:placeholder-shown{text-overflow:ellipsis}/*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/input/style/index.less ***!
  \**********************************************************************************************************************************************************************************************************************************************************/.zk-input-affix-wrapper:-moz-placeholder-shown{text-overflow:ellipsis}.zk-input-affix-wrapper:placeholder-shown{text-overflow:ellipsis}.zk-input-show-count-suffix{color:rgba(0,0,0,.45)}.zk-input-show-count-has-suffix{margin-right:2px}.anticon.zk-input-clear-icon:active{color:rgba(0,0,0,.85)}.anticon.zk-input-clear-icon-has-suffix{margin:0 4px}.zk-input:-moz-placeholder-shown{text-overflow:ellipsis}.zk-input:placeholder-shown{text-overflow:ellipsis}.zk-input-group-addon .zk-select-open .zk-select-selector{color:var(--zk-primary-color)}.zk-input-textarea-show-count{position:relative}.zk-input-textarea-show-count>.zk-input{height:100%}.zk-input-textarea-show-count:after{bottom:8px;color:rgba(0,0,0,.45);content:attr(data-count);font-size:12px;pointer-events:none;position:absolute;right:12px;white-space:nowrap;z-index:1}.zk-input-textarea-rtl.zk-input-textarea-show-count:after{text-align:left}.zk-input-affix-wrapper-rtl .zk-input-clear-icon-has-suffix{margin-left:4px;margin-right:0}/*!***********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/layout/style/index.less ***!
  \***********************************************************************************************************************************************************************************************************************************************************/.zk-layout.zk-layout-has-sider{flex-direction:row}.zk-layout.zk-layout-has-sider>.zk-layout,.zk-layout.zk-layout-has-sider>.zk-layout-content{width:0}.zk-layout-sider-children .zk-menu.zk-menu-inline-collapsed{width:auto}.zk-layout-sider-has-trigger{padding-bottom:48px}/*!*********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/list/style/index.less ***!
  \*********************************************************************************************************************************************************************************************************************************************************//*!*********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/spin/style/index.less ***!
  \*********************************************************************************************************************************************************************************************************************************************************/.zk-spin-nested-loading>div>.zk-spin.zk-spin-show-text .zk-spin-dot{margin-top:-20px}.zk-spin-nested-loading>div>.zk-spin-sm.zk-spin-show-text .zk-spin-dot{margin-top:-17px}.zk-spin-nested-loading>div>.zk-spin-lg.zk-spin-show-text .zk-spin-dot{margin-top:-26px}.zk-spin.zk-spin-show-text .zk-spin-text{display:block}@keyframes antSpinMove{to{opacity:1}}@keyframes antRotate{to{transform:rotate(405deg)}}@keyframes antRotateRtl{to{transform:rotate(-405deg)}}/*!***************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/pagination/style/index.less ***!
  \***************************************************************************************************************************************************************************************************************************************************************/.zk-pagination-item-active{background:#fff;border-color:var(--zk-primary-color);font-weight:500}.zk-pagination-item-active a{color:var(--zk-primary-color)}.zk-pagination-item-active:hover{border-color:var(--zk-primary-5)}.zk-pagination-item-active:focus-visible{border-color:var(--zk-primary-5)}.zk-pagination-item-active:hover a{color:var(--zk-primary-5)}.zk-pagination-item-active:focus-visible a{color:var(--zk-primary-5)}.zk-pagination-options-quick-jumper input:-moz-placeholder-shown{text-overflow:ellipsis}.zk-pagination-options-quick-jumper input:placeholder-shown{text-overflow:ellipsis}.zk-pagination.zk-pagination-disabled .zk-pagination-item-active{background:#e6e6e6}.zk-pagination.zk-pagination-disabled .zk-pagination-item-active a{color:rgba(0,0,0,.25)}/*!********************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/locale-provider/style/index.less ***!
  \********************************************************************************************************************************************************************************************************************************************************************//*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/mentions/style/index.less ***!
  \*************************************************************************************************************************************************************************************************************************************************************/.zk-mentions:-moz-placeholder-shown{text-overflow:ellipsis}.zk-mentions:placeholder-shown{text-overflow:ellipsis}.zk-mentions>textarea:-moz-placeholder-shown{text-overflow:ellipsis}.zk-mentions>textarea:placeholder-shown{text-overflow:ellipsis}.zk-mentions-dropdown{background-color:#fff;border-radius:4px;box-shadow:0 3px 6px -4px rgba(0,0,0,.12),0 6px 16px 0 rgba(0,0,0,.08),0 9px 28px 8px rgba(0,0,0,.05);box-sizing:border-box;color:rgba(0,0,0,.85);font-feature-settings:"tnum";font-size:16px;font-variant:tabular-nums;font-variant:normal;left:-9999px;line-height:1.4;list-style:none;margin:0;outline:0;padding:0;position:absolute;top:-9999px;z-index:1050}.zk-mentions-dropdown-hidden{display:none}.zk-mentions-dropdown-menu{list-style:none;margin-bottom:0;max-height:250px;outline:0;overflow:auto;padding-left:0}.zk-mentions-dropdown-menu-item{color:rgba(0,0,0,.85);cursor:pointer;display:block;font-weight:400;line-height:1.4;min-width:100px;overflow:hidden;padding:5px 16px;position:relative;text-overflow:ellipsis;transition:background .3s ease;white-space:nowrap}.zk-mentions-dropdown-menu-item:hover{background-color:#f5f5f5}.zk-mentions-dropdown-menu-item:first-child{border-radius:4px 4px 0 0}.zk-mentions-dropdown-menu-item:last-child{border-radius:0 0 4px 4px}.zk-mentions-dropdown-menu-item-disabled{color:rgba(0,0,0,.25);cursor:not-allowed}.zk-mentions-dropdown-menu-item-disabled:hover{background-color:#fff;color:rgba(0,0,0,.25);cursor:not-allowed}.zk-mentions-dropdown-menu-item-selected{background-color:#fafafa;color:rgba(0,0,0,.85);font-weight:400}.zk-mentions-dropdown-menu-item-active{background-color:#f5f5f5}/*!************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/message/style/index.less ***!
  \************************************************************************************************************************************************************************************************************************************************************/.zk-message-notice.zk-move-up-leave.zk-move-up-leave-active{animation-duration:.3s;animation-name:MessageMoveOut}@keyframes MessageMoveOut{0%{max-height:150px;opacity:1;padding:8px}to{max-height:0;opacity:0;padding:0}}/*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/modal/style/index.less ***!
  \**********************************************************************************************************************************************************************************************************************************************************/.zk-modal{box-sizing:border-box;color:rgba(0,0,0,.85);font-feature-settings:"tnum";font-size:16px;font-variant:tabular-nums;line-height:1.4;list-style:none;margin:0 auto;max-width:calc(100vw - 32px);padding:0 0 24px;pointer-events:none;position:relative;top:100px;width:auto}.zk-modal.zk-zoom-enter,.zk-modal.zkzoom-appear{animation-duration:.3s;opacity:0;transform:none;-webkit-user-select:none;-moz-user-select:none;user-select:none}.zk-modal-mask{background-color:rgba(0,0,0,.45);bottom:0;height:100%;left:0;position:fixed;right:0;top:0;z-index:1000}.zk-modal-mask-hidden{display:none}.zk-modal-wrap{bottom:0;left:0;outline:0;overflow:auto;position:fixed;right:0;top:0;-webkit-overflow-scrolling:touch;z-index:1000}.zk-modal-title{color:rgba(0,0,0,.85);font-size:18px;font-weight:500;line-height:22px;margin:0;word-wrap:break-word}.zk-modal-content{background-clip:padding-box;background-color:#fff;border:0;border-radius:4px;box-shadow:0 3px 6px -4px rgba(0,0,0,.12),0 6px 16px 0 rgba(0,0,0,.08),0 9px 28px 8px rgba(0,0,0,.05);pointer-events:auto;position:relative}.zk-modal-close{background:0 0;border:0;color:rgba(0,0,0,.45);cursor:pointer;font-weight:700;line-height:1;outline:0;padding:0;position:absolute;right:0;text-decoration:none;top:0;transition:color .3s;z-index:10}.zk-modal-close-x{display:block;font-size:18px;font-style:normal;height:56px;line-height:56px;text-align:center;text-rendering:auto;text-transform:none;width:56px}.zk-modal-close:focus,.zk-modal-close:hover{color:rgba(0,0,0,.75);text-decoration:none}.zk-modal-header{background:#fff;border-bottom:1px solid #f0f0f0;border-radius:4px 4px 0 0;color:rgba(0,0,0,.85);padding:16px 24px}.zk-modal-body{font-size:16px;line-height:1.4;padding:24px;word-wrap:break-word}.zk-modal-footer{background:0 0;border-radius:0 0 4px 4px;border-top:1px solid #f0f0f0;padding:10px 16px;text-align:right}.zk-modal-footer .zk-btn+.zk-btn:not(.zk-dropdown-trigger){margin-bottom:0;margin-left:8px}.zk-modal-open{overflow:hidden}.zk-modal-centered{text-align:center}.zk-modal-centered:before{content:"";display:inline-block;height:100%;vertical-align:middle;width:0}.zk-modal-centered .zk-modal{display:inline-block;padding-bottom:0;text-align:left;top:0;vertical-align:middle}@media (max-width:767px){.zk-modal{margin:8px auto;max-width:calc(100vw - 16px)}.zk-modal-centered .zk-modal{flex:1}}.zk-modal-confirm .zk-modal-header{display:none}.zk-modal-confirm .zk-modal-body{padding:32px 32px 24px}.zk-modal-confirm-body-wrapper:before{content:"";display:table}.zk-modal-confirm-body-wrapper:after{clear:both;content:"";display:table}.zk-modal-confirm-body .zk-modal-confirm-title{color:rgba(0,0,0,.85);display:block;font-size:18px;font-weight:500;line-height:1.4;overflow:hidden}.zk-modal-confirm-body .zk-modal-confirm-content{color:rgba(0,0,0,.85);font-size:16px;margin-top:8px}.zk-modal-confirm-body>.anticon{float:left;font-size:22px;margin-right:16px}.zk-modal-confirm-body>.anticon+.zk-modal-confirm-title+.zk-modal-confirm-content{margin-left:38px}.zk-modal-confirm .zk-modal-confirm-btns{float:right;margin-top:24px}.zk-modal-confirm .zk-modal-confirm-btns .zk-btn+.zk-btn{margin-bottom:0;margin-left:8px}.zk-modal-confirm-error .zk-modal-confirm-body>.anticon{color:var(--zk-error-color)}.zk-modal-confirm-confirm .zk-modal-confirm-body>.anticon,.zk-modal-confirm-warning .zk-modal-confirm-body>.anticon{color:var(--zk-warning-color)}.zk-modal-confirm-info .zk-modal-confirm-body>.anticon{color:var(--zk-info-color)}.zk-modal-confirm-success .zk-modal-confirm-body>.anticon{color:var(--zk-success-color)}.zk-modal-wrap-rtl{direction:rtl}.zk-modal-wrap-rtl .zk-modal-close{left:0;right:auto}.zk-modal-wrap-rtl .zk-modal-footer{text-align:left}.zk-modal-wrap-rtl .zk-modal-footer .zk-btn+.zk-btn{margin-left:0;margin-right:8px}.zk-modal-wrap-rtl .zk-modal-confirm-body{direction:rtl}.zk-modal-wrap-rtl .zk-modal-confirm-body>.anticon{float:right;margin-left:16px;margin-right:0}.zk-modal-wrap-rtl .zk-modal-confirm-body>.anticon+.zk-modal-confirm-title+.zk-modal-confirm-content{margin-left:0;margin-right:38px}.zk-modal-wrap-rtl .zk-modal-confirm-btns{float:left}.zk-modal-wrap-rtl .zk-modal-confirm-btns .zk-btn+.zk-btn{margin-left:0;margin-right:8px}.zk-modal-wrap-rtl.zk-modal-centered .zk-modal{text-align:right}/*!*****************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/notification/style/index.less ***!
  \*****************************************************************************************************************************************************************************************************************************************************************/.zk-notification-bottomLeft .zk-notification-fade-appear.zk-notification-fade-appear-active,.zk-notification-bottomLeft .zk-notification-fade-enter.zk-notification-fade-enter-active,.zk-notification-topLeft .zk-notification-fade-appear.zk-notification-fade-appear-active,.zk-notification-topLeft .zk-notification-fade-enter.zk-notification-fade-enter-active{animation-name:NotificationLeftFadeIn}.zk-notification-fade-appear.zk-notification-fade-appear-active,.zk-notification-fade-enter.zk-notification-fade-enter-active{animation-name:NotificationFadeIn;animation-play-state:running}.zk-notification-fade-leave.zk-notification-fade-leave-active{animation-name:NotificationFadeOut;animation-play-state:running}@keyframes NotificationFadeIn{0%{left:384px;opacity:0}to{left:0;opacity:1}}@keyframes NotificationLeftFadeIn{0%{opacity:0;right:384px}to{opacity:1;right:0}}@keyframes NotificationFadeOut{0%{margin-bottom:16px;max-height:150px;opacity:1}to{margin-bottom:0;max-height:0;opacity:0;padding-bottom:0;padding-top:0}}/*!****************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/page-header/style/index.less ***!
  \****************************************************************************************************************************************************************************************************************************************************************/.zk-page-header.has-breadcrumb{padding-top:12px}.zk-page-header.has-footer{padding-bottom:0}.zk-page-header-back-button:active{color:var(--zk-primary-color-active)}/*!************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/popover/style/index.less ***!
  \************************************************************************************************************************************************************************************************************************************************************/.zk-popover{box-sizing:border-box;color:rgba(0,0,0,.85);cursor:auto;font-feature-settings:"tnum";font-size:16px;font-variant:tabular-nums;font-weight:400;left:0;line-height:1.4;list-style:none;margin:0;padding:0;position:absolute;text-align:left;top:0;-webkit-user-select:text;-moz-user-select:text;user-select:text;white-space:normal;z-index:1030}.zk-popover:after{background:hsla(0,0%,100%,.01);content:"";position:absolute}.zk-popover-hidden{display:none}.zk-popover-placement-top,.zk-popover-placement-topLeft,.zk-popover-placement-topRight{padding-bottom:10px}.zk-popover-placement-right,.zk-popover-placement-rightBottom,.zk-popover-placement-rightTop{padding-left:10px}.zk-popover-placement-bottom,.zk-popover-placement-bottomLeft,.zk-popover-placement-bottomRight{padding-top:10px}.zk-popover-placement-left,.zk-popover-placement-leftBottom,.zk-popover-placement-leftTop{padding-right:10px}.zk-popover-inner{background-clip:padding-box;background-color:#fff;border-radius:4px;box-shadow:0 3px 6px -4px rgba(0,0,0,.12),0 6px 16px 0 rgba(0,0,0,.08),0 9px 28px 8px rgba(0,0,0,.05)}@media (-ms-high-contrast:none),screen and (-ms-high-contrast:active){.zk-popover-inner{box-shadow:0 3px 6px -4px rgba(0,0,0,.12),0 6px 16px 0 rgba(0,0,0,.08),0 9px 28px 8px rgba(0,0,0,.05)}}.zk-popover-title{border-bottom:1px solid #f0f0f0;color:rgba(0,0,0,.85);font-weight:500;margin:0;min-height:32px;min-width:177px;padding:5px 16px 4px}.zk-popover-inner-content{color:rgba(0,0,0,.85);padding:12px 16px}.zk-popover-message{color:rgba(0,0,0,.85);font-size:16px;padding:4px 0 12px;position:relative}.zk-popover-message>.anticon{color:var(--zk-warning-color);font-size:16px;position:absolute;top:7.2px}.zk-popover-message-title{padding-left:24px}.zk-popover-buttons{margin-bottom:4px;text-align:right}.zk-popover-buttons button{margin-left:8px}.zk-popover-arrow{background:0 0;display:block;height:8.48528137px;overflow:hidden;pointer-events:none;position:absolute;width:8.48528137px}.zk-popover-arrow-content{background-color:#fff;bottom:0;content:"";display:block;height:6px;left:0;margin:auto;pointer-events:auto;position:absolute;right:0;top:0;width:6px}.zk-popover-placement-top .zk-popover-arrow,.zk-popover-placement-topLeft .zk-popover-arrow,.zk-popover-placement-topRight .zk-popover-arrow{bottom:1.51471863px}.zk-popover-placement-top .zk-popover-arrow-content,.zk-popover-placement-topLeft .zk-popover-arrow-content,.zk-popover-placement-topRight .zk-popover-arrow-content{box-shadow:3px 3px 7px rgba(0,0,0,.07);transform:translateY(-4.24264069px) rotate(45deg)}.zk-popover-placement-top .zk-popover-arrow{left:50%;transform:translateX(-50%)}.zk-popover-placement-topLeft .zk-popover-arrow{left:16px}.zk-popover-placement-topRight .zk-popover-arrow{right:16px}.zk-popover-placement-right .zk-popover-arrow,.zk-popover-placement-rightBottom .zk-popover-arrow,.zk-popover-placement-rightTop .zk-popover-arrow{left:1.51471863px}.zk-popover-placement-right .zk-popover-arrow-content,.zk-popover-placement-rightBottom .zk-popover-arrow-content,.zk-popover-placement-rightTop .zk-popover-arrow-content{box-shadow:-3px 3px 7px rgba(0,0,0,.07);transform:translateX(4.24264069px) rotate(45deg)}.zk-popover-placement-right .zk-popover-arrow{top:50%;transform:translateY(-50%)}.zk-popover-placement-rightTop .zk-popover-arrow{top:12px}.zk-popover-placement-rightBottom .zk-popover-arrow{bottom:12px}.zk-popover-placement-bottom .zk-popover-arrow,.zk-popover-placement-bottomLeft .zk-popover-arrow,.zk-popover-placement-bottomRight .zk-popover-arrow{top:1.51471863px}.zk-popover-placement-bottom .zk-popover-arrow-content,.zk-popover-placement-bottomLeft .zk-popover-arrow-content,.zk-popover-placement-bottomRight .zk-popover-arrow-content{box-shadow:-2px -2px 5px rgba(0,0,0,.06);transform:translateY(4.24264069px) rotate(45deg)}.zk-popover-placement-bottom .zk-popover-arrow{left:50%;transform:translateX(-50%)}.zk-popover-placement-bottomLeft .zk-popover-arrow{left:16px}.zk-popover-placement-bottomRight .zk-popover-arrow{right:16px}.zk-popover-placement-left .zk-popover-arrow,.zk-popover-placement-leftBottom .zk-popover-arrow,.zk-popover-placement-leftTop .zk-popover-arrow{right:1.51471863px}.zk-popover-placement-left .zk-popover-arrow-content,.zk-popover-placement-leftBottom .zk-popover-arrow-content,.zk-popover-placement-leftTop .zk-popover-arrow-content{box-shadow:3px -3px 7px rgba(0,0,0,.07);transform:translateX(-4.24264069px) rotate(45deg)}.zk-popover-placement-left .zk-popover-arrow{top:50%;transform:translateY(-50%)}.zk-popover-placement-leftTop .zk-popover-arrow{top:12px}.zk-popover-placement-leftBottom .zk-popover-arrow{bottom:12px}.zk-popover-magenta .zk-popover-arrow-content,.zk-popover-magenta .zk-popover-inner,.zk-popover-pink .zk-popover-arrow-content,.zk-popover-pink .zk-popover-inner{background-color:#eb2f96}.zk-popover-red .zk-popover-arrow-content,.zk-popover-red .zk-popover-inner{background-color:#f5222d}.zk-popover-volcano .zk-popover-arrow-content,.zk-popover-volcano .zk-popover-inner{background-color:#fa541c}.zk-popover-orange .zk-popover-arrow-content,.zk-popover-orange .zk-popover-inner{background-color:#fa8c16}.zk-popover-yellow .zk-popover-arrow-content,.zk-popover-yellow .zk-popover-inner{background-color:#fadb14}.zk-popover-gold .zk-popover-arrow-content,.zk-popover-gold .zk-popover-inner{background-color:#faad14}.zk-popover-cyan .zk-popover-arrow-content,.zk-popover-cyan .zk-popover-inner{background-color:#13c2c2}.zk-popover-lime .zk-popover-arrow-content,.zk-popover-lime .zk-popover-inner{background-color:#a0d911}.zk-popover-green .zk-popover-arrow-content,.zk-popover-green .zk-popover-inner{background-color:#52c41a}.zk-popover-blue .zk-popover-arrow-content,.zk-popover-blue .zk-popover-inner{background-color:#24292b}.zk-popover-geekblue .zk-popover-arrow-content,.zk-popover-geekblue .zk-popover-inner{background-color:#2f54eb}.zk-popover-purple .zk-popover-arrow-content,.zk-popover-purple .zk-popover-inner{background-color:#722ed1}.zk-popover-rtl{direction:rtl;text-align:right}.zk-popover-rtl .zk-popover-message-title{padding-left:16px;padding-right:24px}.zk-popover-rtl .zk-popover-buttons{text-align:left}.zk-popover-rtl .zk-popover-buttons button{margin-left:0;margin-right:8px}/*!***************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/popconfirm/style/index.less ***!
  \***************************************************************************************************************************************************************************************************************************************************************//*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/progress/style/index.less ***!
  \*************************************************************************************************************************************************************************************************************************************************************/.zk-progress-steps-item-active{background:var(--zk-primary-color)}.zk-progress-show-info .zk-progress-outer{margin-right:calc(-2em - 8px);padding-right:calc(2em + 8px)}.zk-progress-status-active .zk-progress-bg:before{animation:zk-progress-active 2.4s cubic-bezier(.23,1,.32,1) infinite;background:#fff;border-radius:10px;bottom:0;content:"";left:0;opacity:0;position:absolute;right:0;top:0}@keyframes zk-progress-active{0%{opacity:.1;transform:translateX(-100%) scaleX(0)}20%{opacity:.5;transform:translateX(-100%) scaleX(0)}to{opacity:0;transform:translateX(0) scaleX(1)}}.zk-progress-rtl.zk-progress-show-info .zk-progress-outer{margin-left:calc(-2em - 8px);margin-right:0;padding-left:calc(2em + 8px);padding-right:0}/*!*********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/rate/style/index.less ***!
  \*********************************************************************************************************************************************************************************************************************************************************//*!***********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/result/style/index.less ***!
  \***********************************************************************************************************************************************************************************************************************************************************//*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/skeleton/style/index.less ***!
  \*************************************************************************************************************************************************************************************************************************************************************/.zk-skeleton.zk-skeleton-active .zk-skeleton-avatar,.zk-skeleton.zk-skeleton-active .zk-skeleton-button,.zk-skeleton.zk-skeleton-active .zk-skeleton-content .zk-skeleton-paragraph>li,.zk-skeleton.zk-skeleton-active .zk-skeleton-content .zk-skeleton-title,.zk-skeleton.zk-skeleton-active .zk-skeleton-image,.zk-skeleton.zk-skeleton-active .zk-skeleton-input{animation:zk-skeleton-loading 1.4s ease infinite;background:linear-gradient(90deg,hsla(0,0%,75%,.2) 25%,hsla(0,0%,51%,.24) 37%,hsla(0,0%,75%,.2) 63%);background-size:400% 100%}@keyframes zk-skeleton-loading{0%{background-position:100% 50%}to{background-position:0 50%}}.zk-skeleton-rtl.zk-skeleton.zk-skeleton-active .zk-skeleton-avatar,.zk-skeleton-rtl.zk-skeleton.zk-skeleton-active .zk-skeleton-content .zk-skeleton-paragraph>li,.zk-skeleton-rtl.zk-skeleton.zk-skeleton-active .zk-skeleton-content .zk-skeleton-title{animation-name:zk-skeleton-loading-rtl}@keyframes zk-skeleton-loading-rtl{0%{background-position:0 50%}to{background-position:100% 50%}}/*!***********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/slider/style/index.less ***!
  \***********************************************************************************************************************************************************************************************************************************************************/.zk-slider-tooltip .zk-tooltip-inner{min-width:unset}.zk-slider-handle.zk-tooltip-open{border-color:var(--zk-primary-color)}.zk-slider-mark-text-active{color:rgba(0,0,0,.85)}.zk-slider-dot-active{border-color:var(--zk-primary-color-deprecated-t-50)}/*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/space/style/index.less ***!
  \**********************************************************************************************************************************************************************************************************************************************************//*!**************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/statistic/style/index.less ***!
  \**************************************************************************************************************************************************************************************************************************************************************//*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/steps/style/index.less ***!
  \**********************************************************************************************************************************************************************************************************************************************************/.zk-steps-navigation .zk-steps-item.zk-steps-item-active:before{left:0;width:100%}.zk-steps-navigation.zk-steps-vertical>.zk-steps-item.zk-steps-item-active:before{display:block;height:calc(100% - 24px);left:unset;right:0;top:0;width:3px}.zk-steps-rtl.zk-steps-with-progress.zk-steps-horizontal.zk-steps-label-horizontal .zk-steps-item:first-child.zk-steps-item-active{padding-right:4px}/*!***********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/switch/style/index.less ***!
  \***********************************************************************************************************************************************************************************************************************************************************/.zk-switch:not(.zk-switch-disabled):active .zk-switch-handle:before{left:0;right:-30%}.zk-switch:not(.zk-switch-disabled):active.zk-switch-checked .zk-switch-handle:before{left:-30%;right:0}.zk-switch-rtl:not(.zk-switch-rtl-disabled):active .zk-switch-handle:before{left:-30%;right:0}.zk-switch-rtl:not(.zk-switch-rtl-disabled):active.zk-switch-checked .zk-switch-handle:before{left:0;right:-30%}/*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/table/style/index.less ***!
  \**********************************************************************************************************************************************************************************************************************************************************/.zk-table-thead th.zk-table-column-has-sorters{cursor:pointer;transition:all .3s}.zk-table-thead th.zk-table-column-has-sorters:hover{background:rgba(0,0,0,.04)}.zk-table-thead th.zk-table-column-has-sorters:hover:before{background-color:transparent!important}.zk-table-thead th.zk-table-column-has-sorters.zk-table-cell-fix-left:hover,.zk-table-thead th.zk-table-column-has-sorters.zk-table-cell-fix-right:hover{background:#f5f5f5}.zk-table-column-sorter-down.active,.zk-table-column-sorter-up.active{color:var(--zk-primary-color)}.zk-table-filter-trigger.active{color:var(--zk-primary-color)}.zk-table-filter-dropdown{background-color:#fff;border-radius:4px;box-shadow:0 3px 6px -4px rgba(0,0,0,.12),0 6px 16px 0 rgba(0,0,0,.08),0 9px 28px 8px rgba(0,0,0,.05);box-sizing:border-box;color:rgba(0,0,0,.85);font-feature-settings:"tnum";font-size:16px;font-variant:tabular-nums;line-height:1.4;list-style:none;margin:0;min-width:120px;padding:0}.zk-table-filter-dropdown .zk-dropdown-menu{border:0;box-shadow:none;max-height:264px;overflow-x:hidden}.zk-table-filter-dropdown .zk-dropdown-menu:empty:after{color:rgba(0,0,0,.25);content:"Not Found";display:block;font-size:12px;padding:8px 0;text-align:center}.zk-table-filter-dropdown-tree{padding:8px 8px 0}.zk-table-filter-dropdown-tree .zk-tree-treenode .zk-tree-node-content-wrapper:hover{background-color:#f5f5f5}.zk-table-filter-dropdown-tree .zk-tree-treenode-checkbox-checked .zk-tree-node-content-wrapper,.zk-table-filter-dropdown-tree .zk-tree-treenode-checkbox-checked .zk-tree-node-content-wrapper:hover{background-color:var(--zk-primary-2)}.zk-table-filter-dropdown-search{border-bottom:1px solid #f0f0f0;padding:8px}.zk-table-filter-dropdown-search-input input{min-width:140px}.zk-table-filter-dropdown-search-input .anticon{color:rgba(0,0,0,.25)}.zk-table-filter-dropdown-checkall{margin-bottom:4px;margin-left:4px;width:100%}.zk-table-filter-dropdown-submenu>ul{max-height:calc(100vh - 130px);overflow-x:hidden;overflow-y:auto}.zk-table-filter-dropdown .zk-checkbox-wrapper+span,.zk-table-filter-dropdown-submenu .zk-checkbox-wrapper+span{padding-left:8px}.zk-table-filter-dropdown-btns{background-color:inherit;border-top:1px solid #f0f0f0;display:flex;justify-content:space-between;overflow:hidden;padding:7px 8px}.zk-table-row-expand-icon:active{color:var(--zk-primary-color-active)}.zk-table-row-expand-icon:active{border-color:currentcolor}.zk-table-row-expand-icon-collapsed:before{transform:rotate(-180deg)}.zk-table-row-expand-icon-collapsed:after{transform:rotate(0)}.zk-table-sticky-holder,.zk-table-sticky-scroll{background:#fff;position:sticky;z-index:3}.zk-table-sticky-scroll{align-items:center;border-top:1px solid #f0f0f0;bottom:0;display:flex;opacity:.6}.zk-table-sticky-scroll:hover{transform-origin:center bottom}.zk-table-sticky-scroll-bar{background-color:rgba(0,0,0,.35);border-radius:4px;height:8px}.zk-table-sticky-scroll-bar-active,.zk-table-sticky-scroll-bar:hover{background-color:rgba(0,0,0,.8)}.zk-table-rtl .zk-table-thead tr th.zk-table-column-has-sorters .zk-table-filter-column-title{padding:0 0 0 2.3em}.zk-dropdown-menu-submenu-rtl.zk-table-filter-dropdown .zk-checkbox-wrapper+span,.zk-dropdown-menu-submenu-rtl.zk-table-filter-dropdown-submenu .zk-checkbox-wrapper+span,.zk-dropdown-rtl .zk-table-filter-dropdown .zk-checkbox-wrapper+span,.zk-dropdown-rtl .zk-table-filter-dropdown-submenu .zk-checkbox-wrapper+span{padding-left:0;padding-right:8px}.zk-table-wrapper-rtl .zk-table-row-expand-icon-collapsed:before{transform:rotate(180deg)}.zk-table-wrapper-rtl .zk-table-row-expand-icon-collapsed:after{transform:rotate(0)}/*!*********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/tree/style/index.less ***!
  \*********************************************************************************************************************************************************************************************************************************************************/.zk-tree .zk-tree-treenode-active .zk-tree-node-content-wrapper{background:#f5f5f5}.zk-tree-show-line .zk-tree-indent-unit{height:100%;position:relative}.zk-tree-show-line .zk-tree-indent-unit:before{border-right:1px solid #bdbfbf;bottom:-4px;content:"";position:absolute;right:12px;top:0}.zk-tree-show-line .zk-tree-indent-unit-end:before{display:none}.zk-tree-show-line .zk-tree-switcher{background:#fff}.zk-tree-show-line .zk-tree-switcher-line-icon{vertical-align:-.15em}.zk-tree-rtl.zk-tree-show-line .zk-tree-indent-unit:before{border-left:1px solid #bdbfbf;border-right:none;left:-13px;right:auto}.zk-tree-select-dropdown-rtl .zk-select-tree-checkbox{margin:4px 0 0 8px}/*!****************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/time-picker/style/index.less ***!
  \****************************************************************************************************************************************************************************************************************************************************************//*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/timeline/style/index.less ***!
  \*************************************************************************************************************************************************************************************************************************************************************//*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/transfer/style/index.less ***!
  \*************************************************************************************************************************************************************************************************************************************************************/.zk-transfer-list-header-dropdown{cursor:pointer;font-size:10px;transform:translateY(10%)}.zk-transfer-list-header-dropdown[disabled]{cursor:not-allowed}.zk-transfer-list-content-item-remove:active{color:var(--zk-primary-color-active)}.zk-transfer-list-content-show-remove .zk-transfer-list-content-item:not(.zk-transfer-list-content-item-disabled):hover{background:0 0;cursor:default}/*!****************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/tree-select/style/index.less ***!
  \****************************************************************************************************************************************************************************************************************************************************************/@keyframes ant-tree-node-fx-do-not-use{0%{opacity:0}to{opacity:1}}@keyframes antCheckboxEffect{0%{opacity:.5;transform:scale(1)}to{opacity:0;transform:scale(1.6)}}.zk-tree-select-dropdown{padding:8px 4px}.zk-tree-select-dropdown-rtl{direction:rtl}.zk-tree-select-dropdown .zk-select-tree{border-radius:0}.zk-tree-select-dropdown .zk-select-tree-list-holder-inner{align-items:stretch}.zk-tree-select-dropdown .zk-select-tree-list-holder-inner .zk-select-tree-treenode .zk-select-tree-node-content-wrapper{flex:auto}.zk-select-tree .zk-select-tree-treenode-active .zk-select-tree-node-content-wrapper{background:#f5f5f5}.zk-select-tree-show-line .zk-select-tree-indent-unit{height:100%;position:relative}.zk-select-tree-show-line .zk-select-tree-indent-unit:before{border-right:1px solid #bdbfbf;bottom:-4px;content:"";position:absolute;right:12px;top:0}.zk-select-tree-show-line .zk-select-tree-indent-unit-end:before{display:none}.zk-select-tree-show-line .zk-select-tree-switcher{background:#fff}.zk-select-tree-show-line .zk-select-tree-switcher-line-icon{vertical-align:-.15em}.zk-tree-select-dropdown-rtl .zk-select-tree .zk-select-tree-switcher_close .zk-select-tree-switcher-icon svg{transform:rotate(90deg)}.zk-tree-select-dropdown-rtl .zk-select-tree .zk-select-tree-switcher-loading-icon{transform:scaleY(-1)}/*!***************************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/typography/style/index.less ***!
  \***************************************************************************************************************************************************************************************************************************************************************/a.zk-typography.zk-typography-danger:active{color:#0d0c0c}.zk-typography a:active,a.zk-typography:active{color:var(--zk-primary-color-active)}.zk-typography a:active,a.zk-typography:active{text-decoration:none}.zk-typography a.zk-typography-disabled:active,.zk-typography a[disabled]:active,a.zk-typography.zk-typography-disabled:active,a.zk-typography[disabled]:active{color:rgba(0,0,0,.25)}.zk-typography a.zk-typography-disabled:active,.zk-typography a[disabled]:active,a.zk-typography.zk-typography-disabled:active,a.zk-typography[disabled]:active{pointer-events:none}.zk-typography-copy:active,.zk-typography-edit:active,.zk-typography-expand:active{color:var(--zk-primary-color-active)}.zk-typography-ellipsis-single-line{overflow:hidden;text-overflow:ellipsis}a.zk-typography-ellipsis-single-line,span.zk-typography-ellipsis-single-line{vertical-align:bottom}.zk-typography-ellipsis-multiple-line{display:-webkit-box;overflow:hidden;-webkit-line-clamp:3;/*! autoprefixer: ignore next */-webkit-box-orient:vertical}/*!***********************************************************************************************************************************************************************************************************************************************************!*\
  !*** css ./node_modules/css-loader/dist/cjs.js??ruleSet[1].rules[4].use[1]!./node_modules/postcss-loader/dist/cjs.js??ruleSet[1].rules[4].use[2]!./node_modules/less-loader/dist/cjs.js??ruleSet[1].rules[4].use[3]!./components/upload/style/index.less ***!
  \***********************************************************************************************************************************************************************************************************************************************************/html{--zk-primary-color:#24292b;--zk-primary-color-hover:#353738;--zk-primary-color-active:#040505;--zk-primary-color-outline:rgba(36, 41, 43, .2);--zk-primary-1:#656a6b;--zk-primary-2:#595e5e;--zk-primary-3:#4d5152;--zk-primary-4:#414445;--zk-primary-5:#353738;--zk-primary-6:#24292b;--zk-primary-7:#040505;--zk-primary-color-deprecated-pure: ;--zk-primary-color-deprecated-l-35:#76868c;--zk-primary-color-deprecated-l-20:#525e63;--zk-primary-color-deprecated-t-20:#505455;--zk-primary-color-deprecated-t-50:#929495;--zk-primary-color-deprecated-f-12:rgba(36, 41, 43, .12);--zk-primary-color-active-deprecated-f-30:hsla(190, 3%, 41%, .3);--zk-primary-color-active-deprecated-d-02:#606566;--zk-success-color:#65c466;--zk-success-color-hover:#73d13d;--zk-success-color-active:#389e0d;--zk-success-color-outline:rgba(82, 196, 26, .2);--zk-success-color-deprecated-bg:#f6ffed;--zk-success-color-deprecated-border:#b7eb8f;--zk-error-color:#d2211e;--zk-error-color-hover:#ff7875;--zk-error-color-active:#d9363e;--zk-error-color-outline:rgba(255, 77, 79, .2);--zk-error-color-deprecated-bg:#fff2f0;--zk-error-color-deprecated-border:#ffccc7;--zk-warning-color:#faad14;--zk-warning-color-hover:#ffc53d;--zk-warning-color-active:#d48806;--zk-warning-color-outline:rgba(250, 173, 20, .2);--zk-warning-color-deprecated-bg:#fffbe6;--zk-warning-color-deprecated-border:#ffe58f;--zk-info-color:#24292b;--zk-info-color-deprecated-bg:#656a6b;--zk-info-color-deprecated-border:#4d5152;--zk-text-primary:#000;--zk-text-primary-2:#fff4e2;--zk-text-secondary:#666;--zk-text-secondary-2:rgba(255, 251, 243, .5);--zk-text-tertiary:#939393;--zk-text-disabled:#b2b2b2;--zk-text-logo-dark:#fffbf3;--zk-text-logo-light:#232323;--zk-rd-s:4px;--zk-rd-m:8px;--zk-rd-l:12px;--zk-pill:999px;--zk-sp-2:2px;--zk-sp-4:4px;--zk-sp-8:8px;--zk-sp-12:12px;--zk-sp-16:16px;--zk-sp-20:20px;--zk-sp-24:24px;--zk-sp-32:32px;--zk-sp-40:40px;--zk-sp-48:48px;--zk-sp-56:56px;--zk-sp-60:60px;--zk-sp-80:80px;--zk-sp-100:100px;--zk-sp-120:120px;--zk-sp-160:160px}.zk-upload-list .zk-upload-animate-inline-appear,.zk-upload-list .zk-upload-animate-inline-enter,.zk-upload-list .zk-upload-animate-inline-leave{animation-duration:.3s;animation-fill-mode:cubic-bezier(.78,.14,.15,.86)}.zk-upload-list .zk-upload-animate-inline-appear,.zk-upload-list .zk-upload-animate-inline-enter{animation-name:uploadAnimateInlineIn}.zk-upload-list .zk-upload-animate-inline-leave{animation-name:uploadAnimateInlineOut}@keyframes uploadAnimateInlineIn{0%{height:0;margin:0;opacity:0;padding:0;width:0}}@keyframes uploadAnimateInlineOut{to{height:0;margin:0;opacity:0;padding:0;width:0}}</style>
    <style>a,audio,b,body,center,code,del,div,dl,dt,footer,form,h2,h3,h4,h5,header,html,i,iframe,img,li,menu,nav,object,p,pre,q,s,section,span,strong,tr,tt,u,ul,var,video{border:0;font-size:100%;font:inherit;margin:0;padding:0;vertical-align:baseline;-webkit-tap-highlight-color:transparent}footer,header,menu,nav,section{display:block}body{height:100%;line-height:1;width:100%}ul{list-style:none}q{quotes:none}q:after,q:before{content:"";content:none}input:-interal-autofill-selected{background-color:none!important}*,:after,:before{box-sizing:border-box}</style>
    <style>:root{--primary-color:#ff5841;--primary-black-color:#24292b;--primary-blue-color:#1c2029;--primary-bg-color:#fff;--primary-bg-grey-color:#ebebeb;--grey-yellow:#d7d0c8;--grey-yellow-2:hsla(32, 16%, 81%, .4);--deep-blue:#1c2029;--green:#7f816c;--text-color-rock-grey:#24292b;--text-color-color-white:#fff;--aside-space:160px;--max-content-width:1392px;--max-content-width-l:1280px;--max-text-width:752px;--content-width:min(100vw - 2 * var(--aside-space, 160px), var(--max-content-width));--gutter:16px;--large-gutter:109px;--vertical-gutter:60px;--content-width-little:940px;--max-width-medium:786px;--z-index-layer-1:100;--z-index-layer-2:99;--z-index-layer-3:98;--z-index-layer-4:97;--z-index-layer-5:96;--z-index-layer-6:95;--zeekr-gutter:16px;--zeekr-max-content-width:720px;--zeekr-orange:#ed8733;--zeekr-green:#65c466;--zeekr-red:#eb5545;--zeekr-black:#000;--zeekr-grey-yellow-lighter:#f1efeb;--zeekr-grey-yellow-light:#e4e0db;--zeekr-grey-yellow-dark:#d7d0c8;--zeekr-grey-yellow-darker:#cabfb3;--zeekr-deep-green-light:#7f816c;--zeekr-deep-green:#575945;--zeekr-deep-green-dark:#262a1d;--zeekr-blue-light:#3c4a5d;--zeekr-blue:#2b313f;--zeekr-blue-dark:#1c2029;--zeekr-line-color:hsla(180, 2%, 87%, .15);--zeekr-color-rate-100:#24292b;--zeekr-color-rate-70:#66696b;--zeekr-color-rate-50:#919495;--zeekr-color-rate-30:#bdbfbf;--zeekr-color-rate-0:#fff;--zeekr-max-content:1200px;--zeekr-font-size-b6:14px}@media screen and (min-width:576px){:root{--vertical-gutter:80px;--gutter:24px;--zeekr-gutter:30px}}@media screen and (min-width:992px){:root{--gutter:60px;--vertical-gutter:120px;--zeekr-max-content-width:1140px;--zeekr-maxer-content-width:1296px}}</style>
    <style>body,html{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}body{font-size:16px;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;color:#000;font-family:ZeekrText,SF Pro Text,system-ui,-apple-system,Segoe UI,Roboto,Helvetica Neue,Noto Sans,Liberation Sans,Arial,PingFang SC,PingFang TC,Hiragino Sans GB,Microsoft Yahei,sans-serif;overflow-x:hidden}.header-container{max-width:var(--max-width-medium)}.header-container{box-sizing:border-box;margin-left:auto;margin-right:auto;padding-left:var(--gutter);padding-right:var(--gutter);width:100%}@media screen and (min-width:992px){.header-container{max-width:calc(var(--max-content-width) + var(--gutter)*2)}}input{box-shadow:none;outline:0;resize:none;-webkit-tap-highlight-color:transparent}b{font-weight:500}::-webkit-input-placeholder{color:rgba(36,41,43,.3)!important}::-moz-placeholder{color:rgba(36,41,43,.3)!important}@keyframes showUpAnimate{0%{opacity:0;transform:translateY(pc(20))}to{opacity:1;transform:translateY(0)}}@keyframes hideUpAnimate{0%{opacity:1;transform:translateY(0)}to{opacity:0;transform:translateY(pc(20))}}@keyframes showAnimate{0%{opacity:0}to{opacity:1}}pre{overflow:visible;text-wrap:wrap;white-space:pre-wrap}.responsive-image{bottom:0;left:0;position:absolute;right:0;top:0;z-index:1}</style>
    
    <style>@font-face{font-family:swiper-icons;font-style:normal;font-weight:400;src:url("data:application/font-woff;charset=utf-8;base64, d09GRgABAAAAAAZgABAAAAAADAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAABGRlRNAAAGRAAAABoAAAAci6qHkUdERUYAAAWgAAAAIwAAACQAYABXR1BPUwAABhQAAAAuAAAANuAY7+xHU1VCAAAFxAAAAFAAAABm2fPczU9TLzIAAAHcAAAASgAAAGBP9V5RY21hcAAAAkQAAACIAAABYt6F0cBjdnQgAAACzAAAAAQAAAAEABEBRGdhc3AAAAWYAAAACAAAAAj//wADZ2x5ZgAAAywAAADMAAAD2MHtryVoZWFkAAABbAAAADAAAAA2E2+eoWhoZWEAAAGcAAAAHwAAACQC9gDzaG10eAAAAigAAAAZAAAArgJkABFsb2NhAAAC0AAAAFoAAABaFQAUGG1heHAAAAG8AAAAHwAAACAAcABAbmFtZQAAA/gAAAE5AAACXvFdBwlwb3N0AAAFNAAAAGIAAACE5s74hXjaY2BkYGAAYpf5Hu/j+W2+MnAzMYDAzaX6QjD6/4//Bxj5GA8AuRwMYGkAPywL13jaY2BkYGA88P8Agx4j+/8fQDYfA1AEBWgDAIB2BOoAeNpjYGRgYNBh4GdgYgABEMnIABJzYNADCQAACWgAsQB42mNgYfzCOIGBlYGB0YcxjYGBwR1Kf2WQZGhhYGBiYGVmgAFGBiQQkOaawtDAoMBQxXjg/wEGPcYDDA4wNUA2CCgwsAAAO4EL6gAAeNpj2M0gyAACqxgGNWBkZ2D4/wMA+xkDdgAAAHjaY2BgYGaAYBkGRgYQiAHyGMF8FgYHIM3DwMHABGQrMOgyWDLEM1T9/w8UBfEMgLzE////P/5//f/V/xv+r4eaAAeMbAxwIUYmIMHEgKYAYjUcsDAwsLKxc3BycfPw8jEQA/gZBASFhEVExcQlJKWkZWTl5BUUlZRVVNXUNTQZBgMAAMR+E+gAEQFEAAAAKgAqACoANAA+AEgAUgBcAGYAcAB6AIQAjgCYAKIArAC2AMAAygDUAN4A6ADyAPwBBgEQARoBJAEuATgBQgFMAVYBYAFqAXQBfgGIAZIBnAGmAbIBzgHsAAB42u2NMQ6CUAyGW568x9AneYYgm4MJbhKFaExIOAVX8ApewSt4Bic4AfeAid3VOBixDxfPYEza5O+Xfi04YADggiUIULCuEJK8VhO4bSvpdnktHI5QCYtdi2sl8ZnXaHlqUrNKzdKcT8cjlq+rwZSvIVczNiezsfnP/uznmfPFBNODM2K7MTQ45YEAZqGP81AmGGcF3iPqOop0r1SPTaTbVkfUe4HXj97wYE+yNwWYxwWu4v1ugWHgo3S1XdZEVqWM7ET0cfnLGxWfkgR42o2PvWrDMBSFj/IHLaF0zKjRgdiVMwScNRAoWUoH78Y2icB/yIY09An6AH2Bdu/UB+yxopYshQiEvnvu0dURgDt8QeC8PDw7Fpji3fEA4z/PEJ6YOB5hKh4dj3EvXhxPqH/SKUY3rJ7srZ4FZnh1PMAtPhwP6fl2PMJMPDgeQ4rY8YT6Gzao0eAEA409DuggmTnFnOcSCiEiLMgxCiTI6Cq5DZUd3Qmp10vO0LaLTd2cjN4fOumlc7lUYbSQcZFkutRG7g6JKZKy0RmdLY680CDnEJ+UMkpFFe1RN7nxdVpXrC4aTtnaurOnYercZg2YVmLN/d/gczfEimrE/fs/bOuq29Zmn8tloORaXgZgGa78yO9/cnXm2BpaGvq25Dv9S4E9+5SIc9PqupJKhYFSSl47+Qcr1mYNAAAAeNptw0cKwkAAAMDZJA8Q7OUJvkLsPfZ6zFVERPy8qHh2YER+3i/BP83vIBLLySsoKimrqKqpa2hp6+jq6RsYGhmbmJqZSy0sraxtbO3sHRydnEMU4uR6yx7JJXveP7WrDycAAAAAAAH//wACeNpjYGRgYOABYhkgZgJCZgZNBkYGLQZtIJsFLMYAAAw3ALgAeNolizEKgDAQBCchRbC2sFER0YD6qVQiBCv/H9ezGI6Z5XBAw8CBK/m5iQQVauVbXLnOrMZv2oLdKFa8Pjuru2hJzGabmOSLzNMzvutpB3N42mNgZGBg4GKQYzBhYMxJLMlj4GBgAYow/P/PAJJhLM6sSoWKfWCAAwDAjgbRAAB42mNgYGBkAIIbCZo5IPrmUn0hGA0AO8EFTQAA")}:root{--swiper-theme-color:#007aff}.swiper{display:block;list-style:none;margin-left:auto;margin-right:auto;overflow:hidden;padding:0;position:relative;z-index:1}.swiper-vertical>.swiper-wrapper{flex-direction:column}.swiper-wrapper{box-sizing:content-box;display:flex;height:100%;position:relative;transition-property:transform;transition-timing-function:var(--swiper-wrapper-transition-timing-function,initial);width:100%;z-index:1}.swiper-android .swiper-slide,.swiper-ios .swiper-slide,.swiper-wrapper{transform:translateZ(0)}.swiper-horizontal{touch-action:pan-y}.swiper-vertical{touch-action:pan-x}.swiper-slide{display:block;flex-shrink:0;height:100%;position:relative;transition-property:transform;width:100%}.swiper-slide-invisible-blank{visibility:hidden}.swiper-autoheight,.swiper-autoheight .swiper-slide{height:auto}.swiper-autoheight .swiper-wrapper{align-items:flex-start;transition-property:transform,height}.swiper-backface-hidden .swiper-slide{backface-visibility:hidden;transform:translateZ(0)}.swiper-3d.swiper-css-mode .swiper-wrapper{perspective:1200px}.swiper-3d .swiper-wrapper{transform-style:preserve-3d}.swiper-3d{perspective:1200px}.swiper-3d .swiper-cube-shadow,.swiper-3d .swiper-slide{transform-style:preserve-3d}.swiper-css-mode>.swiper-wrapper{overflow:auto;scrollbar-width:none;-ms-overflow-style:none}.swiper-css-mode>.swiper-wrapper::-webkit-scrollbar{display:none}.swiper-css-mode>.swiper-wrapper>.swiper-slide{scroll-snap-align:start start}.swiper-css-mode.swiper-horizontal>.swiper-wrapper{scroll-snap-type:x mandatory}.swiper-css-mode.swiper-vertical>.swiper-wrapper{scroll-snap-type:y mandatory}.swiper-css-mode.swiper-free-mode>.swiper-wrapper{scroll-snap-type:none}.swiper-css-mode.swiper-free-mode>.swiper-wrapper>.swiper-slide{scroll-snap-align:none}.swiper-css-mode.swiper-centered>.swiper-wrapper:before{content:"";flex-shrink:0;order:9999}.swiper-css-mode.swiper-centered>.swiper-wrapper>.swiper-slide{scroll-snap-align:center center;scroll-snap-stop:always}.swiper-css-mode.swiper-centered.swiper-horizontal>.swiper-wrapper>.swiper-slide:first-child{margin-inline-start:var(--swiper-centered-offset-before)}.swiper-css-mode.swiper-centered.swiper-horizontal>.swiper-wrapper:before{height:100%;min-height:1px;width:var(--swiper-centered-offset-after)}.swiper-css-mode.swiper-centered.swiper-vertical>.swiper-wrapper>.swiper-slide:first-child{margin-block-start:var(--swiper-centered-offset-before)}.swiper-css-mode.swiper-centered.swiper-vertical>.swiper-wrapper:before{height:var(--swiper-centered-offset-after);min-width:1px;width:100%}.swiper-3d .swiper-slide-shadow,.swiper-3d .swiper-slide-shadow-bottom,.swiper-3d .swiper-slide-shadow-left,.swiper-3d .swiper-slide-shadow-right,.swiper-3d .swiper-slide-shadow-top{height:100%;left:0;pointer-events:none;position:absolute;top:0;width:100%;z-index:10}.swiper-3d .swiper-slide-shadow{background:rgba(0,0,0,.15)}.swiper-3d .swiper-slide-shadow-left{background-image:linear-gradient(270deg,rgba(0,0,0,.5),transparent)}.swiper-3d .swiper-slide-shadow-right{background-image:linear-gradient(90deg,rgba(0,0,0,.5),transparent)}.swiper-3d .swiper-slide-shadow-top{background-image:linear-gradient(0deg,rgba(0,0,0,.5),transparent)}.swiper-3d .swiper-slide-shadow-bottom{background-image:linear-gradient(180deg,rgba(0,0,0,.5),transparent)}.swiper-lazy-preloader{border:4px solid var(--swiper-preloader-color,var(--swiper-theme-color));border-radius:50%;border-top:4px solid transparent;box-sizing:border-box;height:42px;left:50%;margin-left:-21px;margin-top:-21px;position:absolute;top:50%;transform-origin:50%;width:42px;z-index:10}.swiper-watch-progress .swiper-slide-visible .swiper-lazy-preloader,.swiper:not(.swiper-watch-progress) .swiper-lazy-preloader{animation:swiper-preloader-spin 1s linear infinite}.swiper-lazy-preloader-white{--swiper-preloader-color:#fff}.swiper-lazy-preloader-black{--swiper-preloader-color:#000}@keyframes swiper-preloader-spin{0%{transform:rotate(0)}to{transform:rotate(1turn)}}</style>
    <style>
        .dialog-drawer .zk-drawer-content-wrapper {
            height: auto !important;
            max-height: 80vh
        }

        .dialog-drawer .zk-drawer-content-wrapper .zk-drawer-content {
            border-radius: 8px 8px 0 0
        }

        .common-modal .zk-modal {
            max-width: calc(100vw - var(--gutter)*2)
        }

        .common-modal .zk-modal-body {
            padding: 0
        }

        .common-modal .zk-modal-content {
            border-radius: 8px
        }

        .common-modal-header {
            display: flex;
            justify-content: flex-end;
            padding: 12px
        }

        .common-modal-header-absolute {
            position: absolute;
            right: 0;
            z-index: 99999
        }

        .common-modal-close {
            align-items: center;
            border: 1px solid #9d9a9459;
            border-radius: 999px;
            cursor: pointer;
            display: flex;
            height: 36px;
            justify-content: center;
            width: 36px
        }

        .common-modal-close--dark {
            background: #000
        }

        .common-modal-close--dark svg path {
            fill: #fff
        }
    </style>
    <style>
        .modal-box-body[data-v-ab08518c] {
            padding: 0 16px 60px;
            text-align: center
        }

        .modal-box-title[data-v-ab08518c],
        .modal-box-type[data-v-ab08518c] {
            margin-bottom: 24px
        }

        .modal-box-content[data-v-ab08518c] {
            color: var(--zeekr-color-rate-100);
            font-size: 16px;
            font-weight: 400;
            line-height: 140%;
            margin-bottom: 32px
        }

        .modal-box-ok[data-v-ab08518c] {
            background-color: var(--zeekr-color-rate-100);
            border-radius: 3px;
            color: #fff;
            cursor: pointer;
            font-size: 16px;
            line-height: 140%;
            margin: 0 auto;
            padding: 17px 32px;
            width: 100%
        }

        @media screen and (min-width:992px) {
            .modal-box-title[data-v-ab08518c] {
                font-size: 30px
            }
        }

        @media screen and (min-width:576px) {
            .modal-box-body[data-v-ab08518c] {
                padding: 0 60px 60px
            }

            .modal-box-ok[data-v-ab08518c] {
                width: 242px
            }
        }
    </style>
    <style>
        .svg-icon {
            height: 1em;
            width: 1em;
            fill: currentColor;
            vertical-align: middle
        }
    </style>
    <style>
        .picture[data-v-87c75a0b] {
            font-size: 0
        }

        .picture[data-v-87c75a0b],
        .picture img[data-v-87c75a0b] {
            display: block;
            height: 100%;
            -o-object-fit: cover;
            object-fit: cover;
            width: 100%
        }
    </style>
    <style>@keyframes slideIn-66dcea27{to{transform:translate(-50%)}}@keyframes slideIn1-66dcea27{to{transform:translate(-50%,-50%)}}.mask .adv-wrapper.opened[data-v-66dcea27]{animation:slideIn-66dcea27 1s forwards}@media screen and (min-width:576px){.mask .adv-wrapper.opened[data-v-66dcea27]{animation:slideIn1-66dcea27 1s forwards}}</style>
    
    <style>.mm-enter-active[data-v-324f3f5a],.mm-leave-active[data-v-324f3f5a]{transition:opacity .5s ease}.header-wrapper .content-left .menus .menu-item.actived[data-v-324f3f5a],.header-wrapper .content-right .menus .menu-item.actived[data-v-324f3f5a]{border-bottom:1px solid var(--border-color)}</style>
    <style>
        .notification-item[data-v-4b26e7ff] {
            color: var(--primary-black-color);
            display: flex;
            font-size: 14px;
            justify-content: center;
            line-height: 1.4;
            padding: 16px;
            text-align: center
        }

        .notification-item .structured-text[data-v-4b26e7ff] {
            align-items: center;
            display: flex;
            justify-content: center;
            width: 80vw
        }

        .notification-item .structured-text[data-v-4b26e7ff] .item-wrapper {
            margin-left: 16px
        }

        .notification-item .structured-text[data-v-4b26e7ff] .item-wrapper .zk-btn {
            font-size: 14px
        }

        .notification-item .structured-text[data-v-4b26e7ff] .button-pre-sale {
            font-size: 14px;
            padding: 7px 12px
        }

        .notification-item .structured-text[data-v-4b26e7ff] a {
            text-decoration: underline
        }

        .notification-item .structured-text[data-v-4b26e7ff] a:hover {
            color: var(--primary-black-color)
        }
    </style>
    <style>
        .desktop[data-v-a2d4341e] {
            display: none
        }

        .mobile[data-v-a2d4341e] {
            display: block
        }

        @media screen and (min-width:1280px) {
            .desktop[data-v-a2d4341e] {
                display: block
            }

            .mobile[data-v-a2d4341e] {
                display: none
            }
        }
    </style>
    <style>
        .logo[data-v-18c94385] {
            height: 28px;
            width: 28px
        }
    </style>
    <style>.localization .localization-popup .localization-wrapper .menu-wrapper .menu-col .country-cell.active[data-v-4ef46628]{background-color:#f7f7f7;border-radius:4px;padding:12px 12px 12px 4px}.localization .localization-popup .localization-wrapper .menu-wrapper .menu-col .country-cell span a.active[data-v-4ef46628]{text-decoration:underline}</style>
    <style>.localization-wrapper .country-cell.active[data-v-d4e780d3]{background-color:#f7f7f7;border-radius:4px;padding:12px 12px 12px 4px}.localization-wrapper .country-cell p a.active[data-v-d4e780d3]{text-decoration:underline}</style>
    <style>
        .nav-drawer .zk-drawer-header {
            border: none
        }

        .nav-drawer .drawer-title {
            align-items: center;
            display: flex;
            height: 24px;
            justify-content: space-between
        }

        .nav-drawer .drawer-title .icon {
            cursor: pointer;
            font-size: 24px
        }

        .nav-drawer .nav-lang-menu {
            border: none
        }

        .nav-drawer a {
            text-decoration: none
        }

        .nav-drawer a:hover {
            text-decoration: underline
        }
    </style>
    <style>
        .sc[data-v-20a36129] {
            --space: 16px;
            --v-space: 40px;
            background: #2e2e2e;
            color: #fff4e2;
            padding: var(--v-space) var(--space)
        }

        @media screen and (min-width:576px) {
            .sc[data-v-20a36129] {
                --space: 24px;
                --v-space: 60px
            }
        }

        @media screen and (min-width:992px) {
            .sc[data-v-20a36129] {
                --v-space: 80px
            }
        }

        .sc-wrapper[data-v-20a36129] {
            align-items: stretch;
            display: flex;
            flex-direction: column;
            gap: 24px;
            margin: auto;
            max-width: 1156px
        }

        .sc-wrapper[data-v-20a36129] .zk-btn {
            width: 100%
        }

        @media screen and (min-width:576px) {
            .sc-wrapper[data-v-20a36129] {
                flex-direction: row;
                justify-content: space-between
            }
        }
    </style>
    
    <style>
        .drawer-cs .zk-drawer-content-wrapper {
            height: auto !important
        }

        .drawer-cs .zk-drawer-body {
            padding: 24px !important
        }

        .drawer-cs-content {
            border-radius: 14px 14px 0 0
        }

        .drawer-cs-content-wrapper {
            flex: 1;
            margin-bottom: 32px
        }

        .drawer-cs-content-buttons {
            display: flex;
            flex: 1;
            flex-direction: column;
            width: 100%
        }

        @media screen and (min-width:576px) {
            .drawer-cs-content-buttons {
                flex-direction: row-reverse
            }
        }

        .drawer-cs-content-buttons .button {
            margin-bottom: 10px
        }

        @media screen and (min-width:576px) {
            .drawer-cs-content-buttons .button {
                flex: 1;
                margin: 0 16px 0 0
            }
        }
    </style>
    
    
    <style>
        .vm[data-v-85ef621f] {
            background-color: #fff
        }

        .vm .section-title[data-v-85ef621f] {
            padding: 60px 60px 44px;
            text-align: center
        }

        @media screen and (min-width:576px) {
            .vm .section-title[data-v-85ef621f] {
                padding: 80px 80px 56px
            }
        }

        @media screen and (min-width:992px) {
            .vm .section-title[data-v-85ef621f] {
                padding: 120px 120px 96px
            }
        }

        .vm~.vm>.vm-item[data-v-85ef621f]:first-child {
            padding-top: 0
        }
    </style>
    
    <style>
        .picture[data-v-0760dcc5] {
            font-size: 0
        }

        .picture[data-v-0760dcc5],
        .picture img[data-v-0760dcc5] {
            display: block;
            height: auto;
            -o-object-fit: cover;
            object-fit: cover;
            width: 100%
        }
    </style>
    <style>.swiper-banner[data-v-ae301df9]{background-color:#0f0f0f;height:100vh;min-height:680px;position:relative;width:100%;--swiper-pagination-bullet-border-radius:0;--swiper-pagination-color:hsla(0, 0%, 100%, .3);--swiper-pagination-bullet-width:40px;--swiper-pagination-bullet-height:2px;--swiper-pagination-bullet-inactive-color:hsla(0, 0%, 100%, .3);--swiper-pagination-bullet-inactive-opacity:1;--swiper-pagination-bullet-horizontal-gap:4px;--swiper-pagination-bullet-vertical-gap:8px;--swiper-pagination-bottom:24px}.swiper-banner .swiper[data-v-ae301df9],.swiper-banner-container[data-v-ae301df9]{height:100%;width:100%}.swiper-banner .swiper .slide[data-v-ae301df9],.swiper-banner-container .slide[data-v-ae301df9]{height:100%;position:relative;width:100%}.swiper-banner .swiper .slide[data-v-ae301df9]:before,.swiper-banner-container .slide[data-v-ae301df9]:before{background-color:rgba(0,0,0,.25);content:"";height:100%;left:0;position:absolute;top:0;width:100%;z-index:1}.swiper-banner .swiper .slide-image[data-v-ae301df9],.swiper-banner-container .slide-image[data-v-ae301df9]{height:100%;width:100%}.swiper-banner .swiper .slide-content[data-v-ae301df9],.swiper-banner-container .slide-content[data-v-ae301df9]{align-items:center;bottom:0;box-sizing:border-box;color:#fff4e2;display:flex;flex-direction:column;justify-content:center;left:0;margin:auto;padding:0 16px;position:absolute;right:0;text-align:center;top:0;z-index:2}@media screen and (min-width:576px){.swiper-banner .swiper .slide-content[data-v-ae301df9],.swiper-banner-container .slide-content[data-v-ae301df9]{padding:0 24px}}.swiper-banner .swiper .slide-content-description[data-v-ae301df9],.swiper-banner .swiper .slide-content-title[data-v-ae301df9],.swiper-banner-container .slide-content-description[data-v-ae301df9],.swiper-banner-container .slide-content-title[data-v-ae301df9]{max-width:920px}.swiper-banner .swiper .slide-content-description[data-v-ae301df9],.swiper-banner-container .slide-content-description[data-v-ae301df9]{margin-top:24px}@media screen and (min-width:992px){.swiper-banner .swiper .slide-content-description[data-v-ae301df9],.swiper-banner-container .slide-content-description[data-v-ae301df9]{margin-top:32px}}.swiper-banner .swiper .slide-content-button_layout[data-v-ae301df9],.swiper-banner-container .slide-content-button_layout[data-v-ae301df9]{align-items:center;display:flex;flex-direction:column;margin-top:32px;row-gap:12px}@media screen and (min-width:992px){.swiper-banner .swiper .slide-content-button_layout[data-v-ae301df9],.swiper-banner-container .slide-content-button_layout[data-v-ae301df9]{margin-top:40px}}.swiper-banner .swiper .slide-content-buttons[data-v-ae301df9],.swiper-banner-container .slide-content-buttons[data-v-ae301df9]{-moz-column-gap:12px;column-gap:12px;display:grid;grid-template-columns:1fr;row-gap:16px}.swiper-banner .swiper .slide-content-buttons.extra-buttons[data-v-ae301df9] .zk-btn,.swiper-banner-container .slide-content-buttons.extra-buttons[data-v-ae301df9] .zk-btn{color:#fff4e2}.swiper-banner .swiper .slide-content-buttons[data-v-ae301df9] .zk-btn,.swiper-banner-container .slide-content-buttons[data-v-ae301df9] .zk-btn{width:100%}@media screen and (min-width:576px){.swiper-banner .swiper .slide-content-buttons[data-v-ae301df9],.swiper-banner-container .slide-content-buttons[data-v-ae301df9]{bottom:unset;grid-template-columns:repeat(var(--count),1fr);left:unset;position:static;right:unset}.swiper-banner[data-v-ae301df9]{--swiper-pagination-bottom:32px}}@media screen and (min-width:992px){.swiper-banner[data-v-ae301df9]{--swiper-pagination-bottom:40px}}.swiper-banner[data-v-ae301df9] .swiper-pagination-bullet{position:relative}.swiper-banner[data-v-ae301df9] .swiper-pagination-bullet-active:before{background:#fff;content:"";height:100%;left:0;position:absolute;top:0;width:var(--progress)}</style>
    <style>@media screen and (min-width:992px){.header-container[data-v-7c8031b7]{max-width:100%;padding:0}}.intro[data-v-7c8031b7]{background-color:var(--primary-black-color);height:100vh;position:relative;--space:16px}@media screen and (min-width:576px){.intro[data-v-7c8031b7]{--space:24px}}.intro[data-v-7c8031b7]:after{background-color:rgba(0,0,0,.25);bottom:0;content:"";left:0;position:absolute;right:0;top:0;z-index:1}.intro-content-wrap[data-v-7c8031b7]{align-items:center;border-bottom:none;display:block;justify-content:space-between;padding-left:var(--space);padding-right:var(--space)}.intro-content-wrap .intro-indicator[data-v-7c8031b7]{margin-bottom:24px}@media screen and (min-width:1250px){.intro-content-wrap .intro-indicator[data-v-7c8031b7]{margin-bottom:0}.intro-content-wrap[data-v-7c8031b7]{display:flex;padding-left:24px;padding-right:24px}}.intro .intro-wrapper[data-v-7c8031b7]{color:#fff4e2;height:100%;left:0;position:absolute;top:0;width:100%;z-index:2}.intro .intro-wrapper .intro-content[data-v-7c8031b7]{display:flex;flex-direction:column;height:100vh;justify-content:space-between}.intro .intro-wrapper .intro-content-top[data-v-7c8031b7]{padding-left:var(--space);padding-right:var(--space);padding-top:max(15vh,60px);text-align:center}.intro .intro-wrapper .intro-content-top p[data-v-7c8031b7]{margin-top:20px}.intro .intro-wrapper .intro-content-top p[data-v-7c8031b7],.intro .intro-wrapper .intro-content-top pre[data-v-7c8031b7]{padding:0 var(--space)}.intro .intro-wrapper .intro-content-bottom[data-v-7c8031b7]{background:linear-gradient(180deg,transparent,#000);padding:20px 0 40px}.intro .intro-wrapper .intro-content-bottom .intro-indicator[data-v-7c8031b7]{display:flex;gap:32px;justify-content:space-around}@media screen and (min-width:576px){.intro .intro-wrapper .intro-content-bottom .intro-indicator[data-v-7c8031b7]{justify-content:center}}.intro .intro-wrapper .intro-content-bottom .intro-indicator-item[data-v-7c8031b7]{align-items:center;display:grid;gap:6px;grid-template-columns:24px auto;grid-template-rows:auto auto}.intro .intro-wrapper .intro-content-bottom .intro-indicator-item__icon[data-v-7c8031b7]{height:24px;width:24px}.intro .intro-wrapper .intro-content-bottom .intro-indicator-item__label[data-v-7c8031b7]{align-items:center;display:flex}.intro .intro-wrapper .intro-content-bottom .intro-indicator-item__description[data-v-7c8031b7]{color:hsla(0,0%,100%,.5);grid-column:1/3}@media screen and (max-width:400px){.intro .intro-wrapper .intro-content-bottom .intro-indicator-item__description[data-v-7c8031b7]{max-width:90px;word-wrap:break-word;overflow-wrap:break-word}}@media screen and (min-width:576px){.intro .intro-wrapper .intro-content-bottom .intro-indicator-item[data-v-7c8031b7]{gap:0 16px;grid-template-columns:48px auto}.intro .intro-wrapper .intro-content-bottom .intro-indicator-item__icon[data-v-7c8031b7]{grid-row:1/3;height:48px;width:48px}.intro .intro-wrapper .intro-content-bottom .intro-indicator-item__description[data-v-7c8031b7]{grid-column:2/3}}.intro .intro-wrapper .intro-content-bottom .intro-buttons-item[data-v-7c8031b7]{display:block}.intro .intro-wrapper .intro-content-bottom .intro-buttons-item[data-v-7c8031b7] button{width:100%}@media screen and (min-width:576px){.intro .intro-wrapper .intro-content-bottom .intro-buttons-item[data-v-7c8031b7] button{width:auto}}.intro .intro-wrapper .intro-content-bottom .intro-buttons-item[data-v-7c8031b7]:not(:last-child){margin-bottom:12px}@media screen and (min-width:576px){.intro .intro-wrapper .intro-content-bottom .intro-buttons-item[data-v-7c8031b7]:not(:last-child){margin-bottom:0}.intro .intro-wrapper .intro-content-bottom .intro-buttons[data-v-7c8031b7]{display:flex;gap:24px;justify-content:center}}</style>
    <style>@media screen and (min-width:992px){.header-container[data-v-7c8031b7]{max-width:100%;padding:0}}.intro[data-v-7c8031b7]{background-color:var(--primary-black-color);height:100vh;position:relative;--space:16px}@media screen and (min-width:576px){.intro[data-v-7c8031b7]{--space:24px}}.intro[data-v-7c8031b7]:after{background-color:rgba(0,0,0,.25);bottom:0;content:"";left:0;position:absolute;right:0;top:0;z-index:1}.intro-content-wrap[data-v-7c8031b7]{align-items:center;border-bottom:none;display:block;justify-content:space-between;padding-left:var(--space);padding-right:var(--space)}.intro-content-wrap .intro-indicator[data-v-7c8031b7]{margin-bottom:24px}@media screen and (min-width:1250px){.intro-content-wrap .intro-indicator[data-v-7c8031b7]{margin-bottom:0}.intro-content-wrap[data-v-7c8031b7]{display:flex;padding-left:24px;padding-right:24px}}.intro .intro-wrapper[data-v-7c8031b7]{color:#fff4e2;height:100%;left:0;position:absolute;top:0;width:100%;z-index:2}.intro .intro-wrapper .intro-content[data-v-7c8031b7]{display:flex;flex-direction:column;height:100vh;justify-content:space-between}.intro .intro-wrapper .intro-content-top[data-v-7c8031b7]{padding-left:var(--space);padding-right:var(--space);padding-top:max(15vh,60px);text-align:center}.intro .intro-wrapper .intro-content-top p[data-v-7c8031b7]{margin-top:20px}.intro .intro-wrapper .intro-content-top p[data-v-7c8031b7],.intro .intro-wrapper .intro-content-top pre[data-v-7c8031b7]{padding:0 var(--space)}.intro .intro-wrapper .intro-content-bottom[data-v-7c8031b7]{background:linear-gradient(180deg,transparent,#000);padding:20px 0 40px}.intro .intro-wrapper .intro-content-bottom .intro-indicator[data-v-7c8031b7]{display:flex;gap:32px;justify-content:space-around}@media screen and (min-width:576px){.intro .intro-wrapper .intro-content-bottom .intro-indicator[data-v-7c8031b7]{justify-content:center}}.intro .intro-wrapper .intro-content-bottom .intro-indicator-item[data-v-7c8031b7]{align-items:center;display:grid;gap:6px;grid-template-columns:24px auto;grid-template-rows:auto auto}.intro .intro-wrapper .intro-content-bottom .intro-indicator-item__icon[data-v-7c8031b7]{height:24px;width:24px}.intro .intro-wrapper .intro-content-bottom .intro-indicator-item__label[data-v-7c8031b7]{align-items:center;display:flex}.intro .intro-wrapper .intro-content-bottom .intro-indicator-item__description[data-v-7c8031b7]{color:hsla(0,0%,100%,.5);grid-column:1/3}@media screen and (max-width:400px){.intro .intro-wrapper .intro-content-bottom .intro-indicator-item__description[data-v-7c8031b7]{max-width:90px;word-wrap:break-word;overflow-wrap:break-word}}@media screen and (min-width:576px){.intro .intro-wrapper .intro-content-bottom .intro-indicator-item[data-v-7c8031b7]{gap:0 16px;grid-template-columns:48px auto}.intro .intro-wrapper .intro-content-bottom .intro-indicator-item__icon[data-v-7c8031b7]{grid-row:1/3;height:48px;width:48px}.intro .intro-wrapper .intro-content-bottom .intro-indicator-item__description[data-v-7c8031b7]{grid-column:2/3}}.intro .intro-wrapper .intro-content-bottom .intro-buttons-item[data-v-7c8031b7]{display:block}.intro .intro-wrapper .intro-content-bottom .intro-buttons-item[data-v-7c8031b7] button{width:100%}@media screen and (min-width:576px){.intro .intro-wrapper .intro-content-bottom .intro-buttons-item[data-v-7c8031b7] button{width:auto}}.intro .intro-wrapper .intro-content-bottom .intro-buttons-item[data-v-7c8031b7]:not(:last-child){margin-bottom:12px}@media screen and (min-width:576px){.intro .intro-wrapper .intro-content-bottom .intro-buttons-item[data-v-7c8031b7]:not(:last-child){margin-bottom:0}.intro .intro-wrapper .intro-content-bottom .intro-buttons[data-v-7c8031b7]{display:flex;gap:24px;justify-content:center}}</style>
    <style>
    .picture[data-v-1724b1a7] {
        font-size: 0
    }

    .picture[data-v-1724b1a7],
    .picture img[data-v-1724b1a7] {
        display: block;
        height: 100%;
        -o-object-fit: cover;
        object-fit: cover;
        width: 100%
    }
    </style>
    
    <link rel="stylesheet" href="{{ URL::asset('assets/css/model7x/entry.C5UMiXjq.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/model7x/CookiesSettings.DsUKuXSF.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/model7x/Customise.ARhFhHWG.css') }}">
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/k-OoDXOo.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BeVQipwo.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/CjvzHAil.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/Nqjc1Fg7.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/u7mwZDBe.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/qb28tkBG.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/Cl3ZNpuo.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/G2LJbbNH.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DEqwg3Z9.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/B3d4rC4C.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/C_va_-QJ.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/3r8xHALK.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/ChhP2XA8.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BxOH7hGE.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/C_u28MIu.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DFoo4sSi.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BE5cuYnn.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/Bh0oKDnG.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/Dx94oxYf.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/CHDEDwgp.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/CcEHN0cU.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BUl-ivZ3.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/CptPxLjg.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/Q4sgH9Ev.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/lmt6n1xM.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BLrldk5W.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DRMCgLaJ.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BJuJ1dG8.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DU4X_pIc.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DoDiRolr.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/EM-PG3gf.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/D3CLWaY6.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DbkFeH2u.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DfG8PaRF.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/xO-6PCDg.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BPxmqra0.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BVbkZEY_.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/CFU304S8.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/UUL1vR3r.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/D71nwdZ3.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/orUBBKr_.js') }}">
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DHtLIajk.js') }}"> --}}
    {{-- <link rel="prefetch" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/dlVdvkV2.js')}}">
    <link rel="prefetch" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/Djvd88fK.js')}}">
    <link rel="prefetch" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/CTfUoHh5.js')}}">
    <link rel="icon" href="favicon.png"> --}}
    <script>
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            country_code: "MX",
            language_code: "es"
        });
    </script>
    
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/Notification.DLnV_HCK.css') }}">
    {{-- <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/Logo.CIbHF9WY.css') }}"> --}}
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/Responsive.XZZLbr3I.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/RegionSelector.KOavmoSW.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/Accordion.CLaIZCEU.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/RegionSelectorMobile.DYCeBRff.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/Navigation.CoJSxYuW.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/SimpleCta.DhwfYBFd.css') }}">
    {{-- <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/Footer.BXJ-WWx3.css') }}"> --}}
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/AccordionStyle1.Cs-nSyeP.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/StickyButton.BVX1jOFK.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/ResponsiveVideo.CZReGpPT.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/ResponsiveImage.CLAqZGKU.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/SwiperBanner.C2LI2116.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/pagination.C23OCvus.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/VehicleFullScreen.BZtabk1p.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/VehicleDoubleRow.wBgIR-pv.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/VehicleModel.flnUe6n1.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/News.Br39XGgG.css') }}">

    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DooEJzQ4.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/C_RxFbzR.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/Boi1ty07.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BtELivig.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DRh4Ls1U.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DSNAwe4r.js') }}"> --}}
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DwYtr92K.js') }}">
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/Bw61tHhz.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/B6OSnM7J.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/3t9TQ9-w.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/5nW3Qigg.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/CrUUI2Aq.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DUrn0GNa.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DJ_rf9qS.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BSH0hTK-.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/D8uCoLEF.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BtfR6RlY.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DvoIPcPP.js') }}"> --}}
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/Cover.BUZtEaCV.css') }}">
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BlUjID8l.js') }}"> --}}
    {{-- <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/ImageGrid.BDcRQZEu.css') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BFkGoEP7.js') }}"> --}}
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/TableOfPost.CV8XxpZH.css') }}">
    {{-- <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/_id_.CniliEP9.css') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/C5Ce9xGU.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/s0G4mMFR.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/mxAlsbZM.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/_8FnoMrp.js') }}"> --}}
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/Table.DcVQeZgC.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/ComplexEditor.aoyZHBLO.css') }}">
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/yTemC_lc.js') }}"> --}}
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/policy.BwpY_OVr.css') }}">
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/Pald_mw0.js') }}"> --}}
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/SwiperBannerV1.DHTFTuc7.css') }}">
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/Cx4vMjKJ.js') }}"> --}}
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DZdR0iV_.js') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/StickyNavigation.BeR260Ux.css') }}">
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/n39e7shZ.js') }}"> --}}
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/CarShowV1.dn4F49UA.css') }}">
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/Be6eX9Bu.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/BqFFu_-A.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/OqLrUYez.js') }}"> --}}
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/Scrollbar.CvwNHdMY.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/CarouselModal.l_u_97MH.css') }}">
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/iFnMVxs0.js') }}"> --}}
    <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DLptD0ui.js') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/ModalCard.CEHrOjm2.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/ContentGrid.DIarpp-_.css') }}">
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/c8TA42TF.js') }}"> --}}
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/CoverV1.22sveZX6.css') }}">
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DGvo1MYk.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/MJpGUlvm.js') }}"> --}}
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/GridIntroItem.Rv8SDtSv.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/GridIntro.YPApS8ma.css') }}">
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DtKXcSnb.js') }}"> --}}
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/CarouselV1.DnwRAcq4.css') }}">
    <link rel="stylesheet" crossorigin="" href="{{ URL::asset('assets/css/model7x/ServiceV1.BY7t5_af.css') }}">

    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/DVeWd2-W.js') }}"> --}}
    {{-- <link rel="modulepreload" as="script" crossorigin="" href="{{ URL::asset('assets/css/model7x/Bx5w5IPl.js') }}">     --}}

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    {{-- [CWV] jQuery ya lo carga el layout al final del body (antes bloqueaba el render desde el head); los $(document).ready del contenido quedan en cola --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>{{-- [CWV] defer: se usa dentro de document.ready --}}
    @endsection

@section('content')
    <section class="zeekr-7x ">
        <section class="intro" data-v-7c8031b7>
            <picture class="picture intro-background" style="" data-v-7c8031b7 data-v-1724b1a7>
                <source srcset="{{ URL::asset('assets/images/modelos/7X/1745917602-zeekr-is-coming-to-europe_0628.webp')}}" media="(min-width: 992px)" data-v-1724b1a7>
                <source srcset="{{ URL::asset('assets/images/modelos/7X/143653/1745917602-bg.jpg')}}" media="(min-width: 576px)" data-v-1724b1a7>
                <img src="{{ URL::asset('assets/images/modelos/7X/1745917602-mock-up.webp')}}" loading="lazy" alt="Zeekr" data-v-1724b1a7>
            </picture>
            <div class="intro-wrapper" data-v-7c8031b7>
                <div class="intro-content" data-v-7c8031b7>
                    <div class="intro-content-top" data-v-7c8031b7>
                        <div class="h2" data-v-7c8031b7>
                            <pre style="text-wrap:wrap;white-space:pre-wrap;overflow:visible;" data-v-7c8031b7>Zeekr 7X</pre>
                        </div>
                        <p class="body1" data-v-7c8031b7>Indulge Every Journey</p>
                    </div>
                    <div class="intro-content-bottom" data-v-7c8031b7>
                        <div class="intro-content-wrap" data-v-7c8031b7>
                            <ul class="intro-indicator" data-v-7c8031b7>
                                <li class="intro-indicator-item" keys="0" data-v-7c8031b7>
                                    {{-- <img class="intro-indicator-item__icon" src="{{ URL::asset('assets/images/modelos/X/header/1724930596-intro-icon-1.svg')}}" alt="Hasta 440" data-v-7c8031b7>
                                    <div class="intro-indicator-item__label" style="min-height:0px;" data-v-7c8031b7>
                                    <div style="text-wrap:nowrap;" data-v-7c8031b7><span class="h4" data-v-7c8031b7>Hasta
                                        440</span><span class="body6" data-v-7c8031b7>km</span></div>
                                    </div>
                                    <div class="intro-indicator-item__description body7" style="min-height:0px;" data-v-7c8031b7>
                                    Autonomía de (WLTP) </div> --}}
                                </li>
                                <li class="intro-indicator-item" keys="1" data-v-7c8031b7>
                                    {{-- <img class="intro-indicator-item__icon" src="{{ URL::asset('assets/images/modelos/X/header/1724930600-intro-icon-2.svg')}}" alt="3.8" data-v-7c8031b7>
                                    <div class="intro-indicator-item__label" style="min-height:0px;" data-v-7c8031b7>
                                        <div style="text-wrap:nowrap;" data-v-7c8031b7><span class="h4" data-v-7c8031b7>3.8</span>
                                            <span class="body6" data-v-7c8031b7>s</span>
                                        </div>
                                    </div>
                                    <div class="intro-indicator-item__description body7" style="min-height:0px;" data-v-7c8031b7>0-100
                                    km/h (AWD) </div> --}}
                                </li>
                                <li class="intro-indicator-item" keys="2" data-v-7c8031b7>
                                    {{-- <img class="intro-indicator-item__icon" src="{{ URL::asset('assets/images/modelos/X/header/1728547834-icon.svg')}}" alt="29" data-v-7c8031b7>
                                    <div class="intro-indicator-item__label" style="min-height:0px;" data-v-7c8031b7>
                                    <div style="text-wrap:nowrap;" data-v-7c8031b7><span class="h4" data-v-7c8031b7>29</span><span class="body6" data-v-7c8031b7>min</span></div>
                                    </div>
                                    <div class="intro-indicator-item__description body7" style="min-height:0px;" data-v-7c8031b7>
                                    Tiempo de carga </div> --}}
                                </li>
                            </ul>
                            <div class="intro-buttons" data-v-7c8031b7>
                                {{-- <a href="{{ route('prueba-de-manejo.index') }}" class="intro-buttons-item" aria-label="link" data-v-7c8031b7>
                                    <button class="zk-btn zk-btn-filled-dark zk-btn-round body5" type="button"
                                    ><span>Aparta tu ZEEKR 7X</span>
                                    </button>
                                </a> --}}
                                <a href="https://api.whatsapp.com/send?phone=+5215652042441&text=Quiero más información sobre la promoción de ZEEKR 7X" aria-label="link" class="intro-buttons-item" data-v-7c8031b7>
                                    <button class="zk-btn zk-btn-highlight zk-btn-round body5" type="button">
                                        <span>Aparta tu ZEEKR 7X</span>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <order-dialog data-v-f2742d2a="" modelvalue="false">            
        </order-dialog>
        <section data-v-54c0da0b="" class="cs" index="2" __typename="CarShowV1Record">
            <div data-v-54c0da0b="" class="cs-content">
                <div data-v-54c0da0b="" class="cs-content-header">
                    <div data-v-54c0da0b="" class="cs-content-header-title">
                        <div data-v-54c0da0b="" class="cs-content-header-title-text h3">Colores</div>
                    </div>
                    <div data-v-54c0da0b="" class="cs-content-header-car-switch">
                        <div data-v-54c0da0b="" class="cs-content-header-car-switch-color-name body5">
                            <span data-v-54c0da0b="">Exterior</span> | <span data-v-54c0da0b="">Crystal White</span>
                        </div>

                        <div data-v-54c0da0b="" class="cs-content-header-car-switch-category">
                            {{-- iconos de interior y exterior --}}
                            <div data-v-54c0da0b="" class="cs-content-header-car-switch-category-interior-exterior">
                                <span data-v-54c0da0b="" class="cs-content-header-car-switch-category-interior-exterior-item actived" data-color-name="Exterior" data-img-index="0">
                                    <svg data-v-54c0da0b="" width="16px" height="16px" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path data-v-54c0da0b="" fill-rule="evenodd" clip-rule="evenodd" d="M3.11043 3.96347L3.09144 3.98937L1.5001 6.15941V12.4168H3.22756L3.7154 11.4412L4.06089 10.7502H4.83343H13.1668H13.9393L14.2848 11.4412L14.7727 12.4168H16.5001V6.14066L13.3452 1.5835H4.67442L3.12807 3.93664L3.11043 3.96347ZM17.7501 5.75016V12.8335C17.7501 13.2937 17.377 13.6668 16.9168 13.6668H14.0001L13.1668 12.0002H4.83343L4.0001 13.6668H1.08343C0.6232 13.6668 0.2501 13.2937 0.2501 12.8335V5.75016L1.28025 4.34541C1.2055 3.8435 0.772708 3.4585 0.25 3.4585V2.2085C1.02606 2.2085 1.71203 2.59425 2.12659 3.18448L3.75323 0.709179C3.90731 0.474696 4.16906 0.333496 4.44964 0.333496H13.5634C13.8369 0.333496 14.093 0.467654 14.2486 0.692488L15.925 3.11391C16.3436 2.5637 17.0054 2.2085 17.75 2.2085V3.4585C17.2505 3.4585 16.8331 3.81008 16.7318 4.27928L17.7501 5.75016ZM5.01772 8.91183L4.18438 5.99516L2.98248 6.3385L3.81582 9.25516L5.01772 8.91183ZM13.8159 5.99516L12.9825 8.91183L14.1844 9.25516L15.0177 6.3385L13.8159 5.99516Z" fill="black">
                                        </path>
                                    </svg>
                                </span>
                                <span data-v-54c0da0b="" class="cs-content-header-car-switch-category-interior-exterior-item" data-color-name="Interior" data-img-index="0">
                                    <svg data-v-54c0da0b="" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g data-v-54c0da0b="" clip-path="url(#clip0_7618_10836)">
                                            <path data-v-54c0da0b="" fill-rule="evenodd" clip-rule="evenodd" d="M17.0555 10.6239C16.888 12.5418 15.9567 14.2407 14.564 15.4155L10.6243 15.4155V13.2737C11.9641 13.0196 13.02 11.9636 13.2742 10.6239H17.0555ZM10.0014 12.0822C11.151 12.0811 12.0827 11.1488 12.0827 9.99886C12.0827 8.84827 11.1499 7.91553 9.99935 7.91553C8.84876 7.91553 7.91602 8.84827 7.91602 9.99886C7.91602 11.1488 8.84767 12.0811 9.99733 12.0822C9.998 12.0822 9.99868 12.0822 9.99935 12.0822C10 12.0822 10.0007 12.0822 10.0014 12.0822ZM9.37435 13.2737C8.03459 13.0196 6.97866 11.9636 6.72451 10.6239H2.94318C3.11069 12.5418 4.042 14.2407 5.43468 15.4155L9.37435 15.4155V13.2737ZM9.99935 6.66553C8.37202 6.66553 7.01706 7.83166 6.72451 9.37386H2.94321C3.25962 5.75457 6.29794 2.91553 9.99935 2.91553C13.7008 2.91553 16.7391 5.75457 17.0555 9.37386H13.2742C12.9816 7.83166 11.6267 6.66553 9.99935 6.66553ZM15.0002 16.6655H4.99854C2.97492 15.1451 1.66602 12.7249 1.66602 9.99886C1.66602 5.39649 5.39698 1.66553 9.99935 1.66553C14.6017 1.66553 18.3327 5.39649 18.3327 9.99886C18.3327 12.7249 17.0238 15.1451 15.0002 16.6655Z" fill="black">                                                
                                            </path>
                                        </g>
                                        <defs data-v-54c0da0b="">
                                            <clipPath data-v-54c0da0b="" id="clip0_7618_10836">
                                                <rect data-v-54c0da0b="" width="20" height="20" fill="white">                                                    
                                                </rect>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </span>
                            </div>
                            {{-- fin iconos de interior y exterior --}}

                            <div data-v-54c0da0b=""  class="cs-content-header-car-switch-category-color-wrapper">
                                {{-- circulos de colores exteriorres --}}
                                <div data-v-54c0da0b="" id="exterior-colors" class="cs-content-header-car-switch-category-color-wrapper-selector actived">
                                    <span data-v-54c0da0b="" class="cs-content-header-car-switch-category-color-wrapper-selector-item" data-color-name="Crystal White" data-img-index="0">
                                        <svg data-v-54c0da0b="" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="17" stroke="#FF5841" stroke-width="3" class="selection-border"></circle>
                                            {{-- <circle data-v-54c0da0b="" cx="18" cy="18" r="17" stroke="#FF5841"></circle> <!--es este--> --}}
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" fill="#FFFFFF"></circle>
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" stroke-width="1" fill="#FFFFFF"></circle>
                                        </svg>
                                    </span>
                                    <span data-v-54c0da0b="" class="cs-content-header-car-switch-category-color-wrapper-selector-item" data-color-name="Tech Grey" data-img-index="1">
                                        <svg data-v-54c0da0b="" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">                                            
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" fill="#6D6D6D" class="selection-border" ></circle>
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" stroke-width="1" fill="#6D6D6D"></circle>
                                        </svg>
                                    </span>
                                    <span data-v-54c0da0b="" class="cs-content-header-car-switch-category-color-wrapper-selector-item" data-color-name="Onyx Black" data-img-index="2">
                                        <svg data-v-54c0da0b="" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" fill="#0A0A0A" class="selection-border"></circle>
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" stroke-width="1" fill="#0A0A0A"></circle>
                                        </svg>
                                    </span>
                                    <span data-v-54c0da0b="" class="cs-content-header-car-switch-category-color-wrapper-selector-item" data-color-name="Brook Blue" data-img-index="3">
                                        <svg data-v-54c0da0b="" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" fill="#94A6BB" class="selection-border"></circle>
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" stroke-width="1" fill="#94A6BB"></circle>
                                        </svg>
                                    </span>
                                    <span data-v-54c0da0b="" class="cs-content-header-car-switch-category-color-wrapper-selector-item" data-color-name="Forest Green" data-img-index="4">
                                        <svg data-v-54c0da0b="" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" fill="#396D50" class="selection-border"></circle>
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" stroke-width="1" fill="#396D50"></circle>
                                        </svg>
                                    </span>
                                </div>
                                {{-- fin circulos de colores exteriorres --}}

                                {{--circulos colores interiores                      --}}
                                <div data-v-54c0da0b="" id="interior-colors" class="cs-content-header-car-switch-category-color-wrapper-selector" >
                                    <span data-v-54c0da0b="" class="cs-content-header-car-switch-category-color-wrapper-selector-item" data-color-name="Black" data-img-index="0">
                                        <svg data-v-54c0da0b="" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" >
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="17" stroke="#FF5841" stroke-width="3" class="selection-border"></circle>
                                            {{-- <circle data-v-54c0da0b="" cx="18" cy="18" r="17" stroke="#FF5841"></circle> --}}
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" fill="#343433"></circle>
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" stroke-width="1" fill="#343433"></circle>
                                            <path data-v-54c0da0b="" fill-rule="evenodd" clip-rule="evenodd" d="M18 32C25.7319 32 32 25.7319 32 18H4C4 25.7319 10.2681 32 18 32Z" fill="#1B1B1B"></path>
                                        </svg>
                                    </span>
                                    <span data-v-54c0da0b="" class="cs-content-header-car-switch-category-color-wrapper-selector-item" data-color-name="Black and Grey" data-img-index="1">
                                        <svg data-v-54c0da0b="" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" fill="#6E6E6E" class="selection-border"></circle>
                                            <circle data-v-54c0da0b="" cx="18" cy="18" r="14" stroke-width="1" fill="#6E6E6E"></circle>
                                            <path data-v-54c0da0b="" fill-rule="evenodd" clip-rule="evenodd" d="M18 32C25.7319 32 32 25.7319 32 18H4C4 25.7319 10.2681 32 18 32Z" fill="#202020"></path>
                                        </svg>
                                    </span>
                                </div>
                                {{-- fin colores interiores --}}
                            </div>
                        </div>
                    </div>
                </div>
                
                <div data-v-54c0da0b="" class="cs-content-main">
                    <div data-v-54c0da0b="" class="image">
                        <picture data-v-0760dcc5="" data-v-54c0da0b="" class="picture responsive-image">
                            <source data-v-0760dcc5="" srcset="{{ URL::asset('assets/images/modelos/7X/1745917758-7x-pc1-4.avif')}}" media="(min-width: 992px)">
                            <img data-v-0760dcc5="" src="{{ URL::asset('assets/images/modelos/7X/1745917758-7x-pad-mobile1-4.avif')}}" loading="lazy" alt="">
                        </picture>
                        <picture data-v-0760dcc5="" data-v-54c0da0b="" class="picture responsive-image" style="display: none;">
                            <source data-v-0760dcc5="" srcset="{{ URL::asset('assets/images/modelos/7X/1745917758-7x-pc1-2.avif')}}" media="(min-width: 992px)">
                            <img data-v-0760dcc5="" src="{{ URL::asset('assets/images/modelos/7X/1745917757-7x-pad-mobile1-1.avif')}}" loading="lazy" alt="">
                        </picture>
                        <picture data-v-0760dcc5="" data-v-54c0da0b="" class="picture responsive-image" style="display: none;">
                            <source data-v-0760dcc5="" srcset="{{ URL::asset('assets/images/modelos/7X/1745917758-7x-pc1.avif')}}" media="(min-width: 992px)">
                            <img data-v-0760dcc5="" src="{{ URL::asset('assets/images/modelos/7X/1745917758-7x-pad-mobile1.avif')}}" loading="lazy" alt="">
                        </picture>
                        <picture data-v-0760dcc5="" data-v-54c0da0b="" class="picture responsive-image" style="display: none;">
                            <source data-v-0760dcc5="" srcset="{{ URL::asset('assets/images/modelos/7X/1745917757-7x-pc1-1.avif')}}" media="(min-width: 992px)">
                            <img data-v-0760dcc5="" src="{{ URL::asset('assets/images/modelos/7X/1745917757-7x-pad-mobile1-1.avif')}}" loading="lazy" alt="">
                        </picture>
                        <picture data-v-0760dcc5="" data-v-54c0da0b="" class="picture responsive-image" style="display: none;">
                            <source data-v-0760dcc5="" srcset="{{ URL::asset('assets/images/modelos/7X/1745917757-7x-pc1-3.avif')}}" media="(min-width: 992px)">
                            <img data-v-0760dcc5="" src="{{ URL::asset('assets/images/modelos/7X/1745917757-7x-pad-mobile1-3.avif')}}" loading="lazy" alt="">
                        </picture>
                    </div>
                </div>

                <div data-v-54c0da0b="" class="cs-content-main" style="display: none;">
                    <div data-v-54c0da0b="" class="image">
                        <picture data-v-0760dcc5="" data-v-54c0da0b="" class="picture responsive-image" style="">
                            <img data-v-0760dcc5="" src="{{ URL::asset('assets/images/modelos/7X/1747388345-interior-black.avif')}}" loading="lazy" alt="">
                        </picture>
                        <picture data-v-0760dcc5="" data-v-54c0da0b="" class="picture responsive-image" style="display: none;">
                            <img data-v-0760dcc5="" src="{{ URL::asset('assets/images/modelos/7X/1747388681-interior-blackandgrey.avif')}}" loading="lazy" alt="">
                        </picture>
                    </div>
                </div>

                <div data-v-54c0da0b="" class="cs-content-footer">
                    <ul data-v-54c0da0b="" class="indicator" style="--count: 3;">
                        <li data-v-54c0da0b="" class="indicator-item">
                            <div data-v-54c0da0b="" class="indicator-item__label" style="min-height: 67px;">
                                <div data-v-54c0da0b="">
                                    <span data-v-54c0da0b="" class="h3">800</span>
                                    <span data-v-54c0da0b="" class="unit body6">V</span>
                                </div>
                            </div>
                            <div data-v-54c0da0b="" class="indicator-item__description body5" style="min-height: 22px;">Sistema de alto voltaje</div>
                        </li>
                        <li data-v-54c0da0b="" class="indicator-item">
                            <div data-v-54c0da0b="" class="indicator-item__label" style="min-height: 67px;">
                                <div data-v-54c0da0b="">
                                    <span data-v-54c0da0b="" class="h3">3.8</span>
                                    <span data-v-54c0da0b="" class="unit body6">s</span>
                                </div>
                            </div>
                            <div data-v-54c0da0b="" class="indicator-item__description body5" style="min-height: 22px;">0-100km/h Tiempo de aceleración</div>
                        </li>
                        <li data-v-54c0da0b="" class="indicator-item">
                            <div data-v-54c0da0b="" class="indicator-item__label" style="min-height: 67px;">
                                <div data-v-54c0da0b=""><span data-v-54c0da0b="" class="h3">Hasta 615</span>
                                    <span data-v-54c0da0b="" class="unit body6">km</span>
                                </div>
                            </div>
                            <div data-v-54c0da0b="" class="indicator-item__description body5" style="min-height: 22px;">Autonomía</div>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <div data-v-b99c818c="" class="content-grid" id="asdjklfkasljfkljasf" index="3" __typename="ContentGridRecord">
            <div data-v-b99c818c="" class="content-grid-container">
                <div data-v-b99c818c="" class="content-grid-container-left">
                    <div data-v-b99c818c="" class="content-grid-container-left-tag h5 mb-12">Exterior</div>
                    <div data-v-b99c818c="" class="content-grid-container-left-title h3 mb-12">Diseño que marca tendencia</div>
                    <div data-v-b99c818c="" class="content-grid-container-left-description body4 mb-24">Una expresión elegante con una apariencia fuerte. Una nueva forma de pensar, vivir y conducir.</div>
                    <button data-v-b99c818c="" class="zk-btn zk-btn-primary zk-btn-background-ghost body5 content-grid-container-left-button open-carousel" type="button">
                        <span>Visualiza la galería de exteriores</span>
                        <svg data-v-b99c818c="" class="carousel1-footer-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path data-v-b99c818c="" d="M0.5 10C0.5 4.7533 4.7533 0.5 10 0.5C15.2467 0.5 19.5 4.7533 19.5 10C19.5 15.2467 15.2467 19.5 10 19.5C4.7533 19.5 0.5 15.2467 0.5 10Z" fill="#FF5841" stroke="white"></path>
                            <path data-v-b99c818c="" d="M5.5 10H10M14.5 10H10M10 10V5M10 10V15" stroke="white"> </path>
                        </svg>
                    </button>
                </div>
                <div data-v-b99c818c="" class="content-grid-container-right">
                    <div data-v-b99c818c="" class="content-grid-container-right-container">
                        <div data-v-b99c818c="" class="content-grid-container-right-container-image scale-1">
                            <picture data-v-0760dcc5="" data-v-b99c818c="" class="picture responsive-image">
                                        <source data-v-0760dcc5=""
                                            srcset="{{ URL::asset('assets/images/modelos/7X/1745917547-zeekr-7x-exterior-detail-pc2.avif')}}"
                                            media="(min-width: 992px)"><img data-v-0760dcc5=""
                                            src="{{ URL::asset('assets/images/modelos/7X/1745917546-rectangle-46228947.avif')}}"
                                            loading="lazy" alt="">
                                    </picture>
                                </div>
                                <div data-v-b99c818c="" class="content-grid-container-right-container-image scale-2">
                                    <picture data-v-0760dcc5="" data-v-b99c818c="" class="picture responsive-image">
                                        <img data-v-0760dcc5=""
                                            src="{{ URL::asset('assets/images/modelos/7X/1745917546-rectangle-46228943.avif')}}"
                                            loading="lazy" alt=""></picture>
                                </div>
                            </div>
                            <div data-v-b99c818c="" class="content-grid-container-right-container">
                                <div data-v-b99c818c="" class="content-grid-container-right-container-image scale-2">
                                    <picture data-v-0760dcc5="" data-v-b99c818c="" class="picture responsive-image">
                                        <source data-v-0760dcc5=""
                                            srcset="{{ URL::asset('assets/images/modelos/7X/1745917545-frameless-electric-rearview-pc3.avif')}}"
                                            media="(min-width: 992px)"><img data-v-0760dcc5=""
                                            src="{{ URL::asset('assets/images/modelos/7X/1745917546-rectangle-46228948.avif')}}"
                                            loading="lazy" alt="">
                                    </picture>
                                </div>
                                <div data-v-b99c818c="" class="content-grid-container-right-container-image scale-1">
                                    <picture data-v-0760dcc5="" data-v-b99c818c="" class="picture responsive-image">
                                        <img data-v-0760dcc5=""
                                            src="{{ URL::asset('assets/images/modelos/7X/1745924338-zeekr-7x-exterior-detail-pc4.avif')}}"
                                            loading="lazy" alt=""></picture>
                                </div>
                            </div>
                        </div>
                        <div data-v-b99c818c="" class="content-grid-container-carousel">
                            <div data-v-b99c818c="" class="swiper swiper-initialized swiper-horizontal swiper">
                                <div class="swiper-wrapper" style="transition-duration: 0ms; transition-delay: 0ms;">
                                    <div data-v-b99c818c="" class="swiper-slide">
                                        <div data-v-b99c818c="" class="slide-image">
                                            <picture data-v-0760dcc5="" data-v-b99c818c=""
                                                class="picture responsive-image">
                                                <source data-v-0760dcc5=""
                                                    srcset="{{ URL::asset('assets/images/modelos/7X/1745917547-zeekr-7x-exterior-detail-pc2.avif')}}"
                                                    media="(min-width: 992px)"><img data-v-0760dcc5=""
                                                    src="{{ URL::asset('assets/images/modelos/7X/1745917546-rectangle-46228947.avif')}}"
                                                    loading="lazy" alt="">
                                            </picture>
                                        </div>
                                    </div>
                                    <div data-v-b99c818c="" class="swiper-slide">
                                        <div data-v-b99c818c="" class="slide-image">
                                            <picture data-v-0760dcc5="" data-v-b99c818c=""
                                                class="picture responsive-image"><img data-v-0760dcc5=""
                                                    src="{{ URL::asset('assets/images/modelos/7X/1745917546-rectangle-46228943.avif')}}"
                                                    loading="lazy" alt=""></picture>
                                        </div>
                                    </div>
                                    <div data-v-b99c818c="" class="swiper-slide">
                                        <div data-v-b99c818c="" class="slide-image">
                                            <picture data-v-0760dcc5="" data-v-b99c818c=""
                                                class="picture responsive-image">
                                                <source data-v-0760dcc5=""
                                                    srcset="{{ URL::asset('assets/images/modelos/7X/1745917545-frameless-electric-rearview-pc3.avif')}}"
                                                    media="(min-width: 992px)"><img data-v-0760dcc5=""
                                                    src="{{ URL::asset('assets/images/modelos/7X/1745917546-rectangle-46228948.avif')}}"
                                                    loading="lazy" alt="">
                                            </picture>
                                        </div>
                                    </div>
                                    <div data-v-b99c818c="" class="swiper-slide">
                                        <div data-v-b99c818c="" class="slide-image">
                                            <picture data-v-0760dcc5="" data-v-b99c818c=""
                                                class="picture responsive-image"><img data-v-0760dcc5=""
                                                    src="{{ URL::asset('assets/images/modelos/7X/1745924338-zeekr-7x-exterior-detail-pc4.avif')}}"
                                                    loading="lazy" alt=""></picture>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-v-b99c818c="" class="content-grid-container-carousel-button">
                                <button data-v-b99c818c="" class="zk-btn zk-btn-primary zk-btn-background-ghost body5 button open-carousel" type="button">
                                    <span>Visualiza la galería de exteriores</span>
                                    <svg data-v-b99c818c="" class="carousel1-footer-icon" width="20" height="20"
                                        viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path data-v-b99c818c=""
                                            d="M0.5 10C0.5 4.7533 4.7533 0.5 10 0.5C15.2467 0.5 19.5 4.7533 19.5 10C19.5 15.2467 15.2467 19.5 10 19.5C4.7533 19.5 0.5 15.2467 0.5 10Z"
                                            fill="#FF5841" stroke="white"></path>
                                        <path data-v-b99c818c="" d="M5.5 10H10M14.5 10H10M10 10V5M10 10V15"
                                            stroke="white"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <script>
                            $(document).ready(function () {
                                var swiper = new Swiper('.swiper', {
                                    loop: true,          // Repite el carrusel
                                    centeredSlides: true,
                                    slidesPerView: 1,    // 1 imagen por vista
                                    spaceBetween: 10,
                                    grabCursor: true,    // Cambia el cursor en desktop
                                    pagination: {
                                        el: ".swiper-pagination",
                                        clickable: true,
                                    },
                                    navigation: {
                                        nextEl: ".swiper-button-next",
                                        prevEl: ".swiper-button-prev",
                                    }
                                });
                            });
                        </script>
                    </div>
                    <section data-v-b99c818c=""></section>
                </div>
                <section data-v-4a2301d4="" class="cover" index="4" __typename="CoverV1Record">
                    <div data-v-4a2301d4="" class="background-layout" type="image">
                        <picture data-v-0760dcc5="" data-v-4a2301d4="" class="picture background-layout--content">
                            <source data-v-0760dcc5=""
                                srcset="{{ URL::asset('assets/images/modelos/7X/1745917578-11.avif')}}"
                                media="(min-width: 992px)"><img data-v-0760dcc5=""
                                src="{{ URL::asset('assets/images/modelos/7X/1746607011-mobile.avif')}}"
                                loading="lazy" alt="">
                        </picture>
                    </div>
                    <div data-v-4a2301d4="" class="cover-content header-container"></div>
                </section>
                <div data-v-b99c818c="" class="content-grid" id="asjldfkajsf" index="5" __typename="ContentGridRecord">
                    <div data-v-b99c818c="" class="content-grid-container">
                        <div data-v-b99c818c="" class="content-grid-container-left">
                            <div data-v-b99c818c="" class="content-grid-container-left-tag h5 mb-12">Interior</div>
                            <div data-v-b99c818c="" class="content-grid-container-left-title h3 mb-12">Interior
                                insuperable</div>
                            <div data-v-b99c818c="" class="content-grid-container-left-description body4 mb-24">La
                                elegancia se une a la intuición en cada detalle.</div>
                                <button data-v-b99c818c="" class="zk-btn zk-btn-primary zk-btn-background-ghost body5 content-grid-container-left-button open-exterior"
                                type="button"><span>Visualiza la galería de interiores</span><svg
                                    data-v-b99c818c="" class="carousel1-footer-icon" width="20" height="20"
                                    viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path data-v-b99c818c=""
                                        d="M0.5 10C0.5 4.7533 4.7533 0.5 10 0.5C15.2467 0.5 19.5 4.7533 19.5 10C19.5 15.2467 15.2467 19.5 10 19.5C4.7533 19.5 0.5 15.2467 0.5 10Z"
                                        fill="#FF5841" stroke="white"></path>
                                    <path data-v-b99c818c="" d="M5.5 10H10M14.5 10H10M10 10V5M10 10V15" stroke="white">
                                    </path>
                                </svg></button>
                        </div>
                        <div data-v-b99c818c="" class="content-grid-container-right">
                            <div data-v-b99c818c="" class="content-grid-container-right-container">
                                <div data-v-b99c818c="" class="content-grid-container-right-container-image scale-1">
                                    <picture data-v-0760dcc5="" data-v-b99c818c="" class="picture responsive-image">
                                        <img data-v-0760dcc5=""
                                            src="{{ URL::asset('assets/images/modelos/7X/1745917565-rectangle-46228955.avif')}}"
                                            loading="lazy" alt=""></picture>
                                </div>
                                <div data-v-b99c818c="" class="content-grid-container-right-container-image scale-2">
                                    <picture data-v-0760dcc5="" data-v-b99c818c="" class="picture responsive-image">
                                        <source data-v-0760dcc5=""
                                            srcset="{{ URL::asset('assets/images/modelos/7X/1749114396-interior2-pc.avif')}}"
                                            media="(min-width: 992px)">
                                        <source data-v-0760dcc5=""
                                            srcset="{{ URL::asset('assets/images/modelos/7X/1749114396-interior2-pad.avif')}}"
                                            media="(min-width: 576px)"><img data-v-0760dcc5=""
                                            src="{{ URL::asset('assets/images/modelos/7X/1749114396-interior2-mobile.avif')}}"
                                            loading="lazy" alt="">
                                    </picture>
                                </div>
                            </div>
                            <div data-v-b99c818c="" class="content-grid-container-right-container">
                                <div data-v-b99c818c="" class="content-grid-container-right-container-image scale-2">
                                    <picture data-v-0760dcc5="" data-v-b99c818c="" class="picture responsive-image">
                                        <source data-v-0760dcc5=""
                                            srcset="{{ URL::asset('assets/images/modelos/7X/1749114396-interior1-pc.avif')}}"
                                            media="(min-width: 992px)">
                                        <source data-v-0760dcc5=""
                                            srcset="{{ URL::asset('assets/images/modelos/7X/1749114396-interior1-pad.avif')}}"
                                            media="(min-width: 576px)"><img data-v-0760dcc5=""
                                            src="{{ URL::asset('assets/images/modelos/7X/1749114397-interior1-mobile.avif')}}"
                                            loading="lazy" alt="">
                                    </picture>
                                </div>
                                <div data-v-b99c818c="" class="content-grid-container-right-container-image scale-1">
                                    <picture data-v-0760dcc5="" data-v-b99c818c="" class="picture responsive-image">
                                        <img data-v-0760dcc5=""
                                            src="{{ URL::asset('assets/images/modelos/7X/1745917573-013_zeekr_cx1e_eu.avif')}}"
                                            loading="lazy" alt=""></picture>
                                </div>
                            </div>
                        </div>
                        <div data-v-b99c818c="" class="content-grid-container-carousel">
                            <div data-v-b99c818c="" class="swiper swiper-initialized swiper-horizontal swiper">
                                <div class="swiper-wrapper" style="transition-duration: 0ms; transition-delay: 0ms;">
                                    <div data-v-b99c818c="" class="swiper-slide">
                                        <div data-v-b99c818c="" class="slide-image">
                                            <picture data-v-0760dcc5="" data-v-b99c818c=""
                                                class="picture responsive-image"><img data-v-0760dcc5=""
                                                    src="{{ URL::asset('assets/images/modelos/7X/1745917565-rectangle-46228955.avif')}}"
                                                    loading="lazy" alt=""></picture>
                                        </div>
                                    </div>
                                    <div data-v-b99c818c="" class="swiper-slide">
                                        <div data-v-b99c818c="" class="slide-image">
                                            <picture data-v-0760dcc5="" data-v-b99c818c=""
                                                class="picture responsive-image">
                                                <source data-v-0760dcc5=""
                                                    srcset="{{ URL::asset('assets/images/modelos/7X/1749114396-interior2-pc.avif')}}"
                                                    media="(min-width: 992px)">
                                                <source data-v-0760dcc5=""
                                                    srcset="{{ URL::asset('assets/images/modelos/7X/1749114396-interior2-pad.avif')}}"
                                                    media="(min-width: 576px)"><img data-v-0760dcc5=""
                                                    src="{{ URL::asset('assets/images/modelos/7X/1749114396-interior2-mobile.avif')}}"
                                                    loading="lazy" alt="">
                                            </picture>
                                        </div>
                                    </div>
                                    <div data-v-b99c818c="" class="swiper-slide">
                                        <div data-v-b99c818c="" class="slide-image">
                                            <picture data-v-0760dcc5="" data-v-b99c818c=""
                                                class="picture responsive-image">
                                                <source data-v-0760dcc5=""
                                                    srcset="{{ URL::asset('assets/images/modelos/7X/1749114396-interior1-pc.avif')}}"
                                                    media="(min-width: 992px)">
                                                <source data-v-0760dcc5=""
                                                    srcset="{{ URL::asset('assets/images/modelos/7X/1749114396-interior1-pad.avif')}}"
                                                    media="(min-width: 576px)"><img data-v-0760dcc5=""
                                                    src="{{ URL::asset('assets/images/modelos/7X/1749114397-interior1-mobile.avif')}}"
                                                    loading="lazy" alt="">
                                            </picture>
                                        </div>
                                    </div>
                                    <div data-v-b99c818c="" class="swiper-slide">
                                        <div data-v-b99c818c="" class="slide-image">
                                            <picture data-v-0760dcc5="" data-v-b99c818c=""
                                                class="picture responsive-image"><img data-v-0760dcc5=""
                                                    src="{{ URL::asset('assets/images/modelos/7X/1745917573-013_zeekr_cx1e_eu.avif')}}"
                                                    loading="lazy" alt=""></picture>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-v-b99c818c="" class="content-grid-container-carousel-button"><button
                                    data-v-b99c818c=""
                                    class="zk-btn zk-btn-primary zk-btn-background-ghost body5 button open-exterior"
                                    type="button"><span>Visualiza la galería de interiores</span><svg
                                        data-v-b99c818c="" class="carousel1-footer-icon" width="20" height="20"
                                        viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path data-v-b99c818c=""
                                            d="M0.5 10C0.5 4.7533 4.7533 0.5 10 0.5C15.2467 0.5 19.5 4.7533 19.5 10C19.5 15.2467 15.2467 19.5 10 19.5C4.7533 19.5 0.5 15.2467 0.5 10Z"
                                            fill="#FF5841" stroke="white"></path>
                                        <path data-v-b99c818c="" d="M5.5 10H10M14.5 10H10M10 10V5M10 10V15"
                                            stroke="white"></path>
                                    </svg></button></div>
                        </div>
                    </div>
                    <section data-v-b99c818c=""></section>
                </div>
                
                <section data-v-1ee823e9="" class="gi dark new-gi" id="mx_safety" index="6"
                    __typename="GridIntroRecord">
                    <div data-v-1ee823e9="" class="gi-tagline h5">Performance</div>
                    <div data-v-1ee823e9="" class="gi-title h2" style="color: rgb(255, 244, 226);">Performance superior
                    </div>
                    
                    <div data-v-1ee823e9="" class="gi-content">
                        
                        <div data-v-3666257e="" data-v-1ee823e9="" class="gi-item new-gi-item gi-content-item">
                            <div data-v-3666257e="" class="gi-item-image">
                                <picture data-v-0760dcc5="" data-v-3666257e="" class="picture responsive-image">
                                    <source data-v-0760dcc5=""
                                        srcset="{{ URL::asset('assets/images/modelos/7X/1746767858-pc.avif')}}"
                                        media="(min-width: 992px)">
                                    <source data-v-0760dcc5=""
                                        srcset="{{ URL::asset('assets/images/modelos/7X/1746767858-pad.avif')}}"
                                        media="(min-width: 576px)"><img data-v-0760dcc5=""
                                        src="{{ URL::asset('assets/images/modelos/7X/1746767858-mobile.avif')}}"
                                        loading="lazy" alt="">
                                </picture>
                                <div data-v-3666257e="" class="gi-item-image-footer h5 ltr">
                                    <span data-v-3666257e="">Batería 100kWh</span>
                                </div>
                            </div>
                            <div data-v-3666257e="" class="gi-item-content" style="display: none;">
                                <div data-v-3666257e="" class="content-wrapper">
                                    <div data-v-3666257e="" class="gi-item-content-title h5">Batería 100kWh</div>
                                    <div data-v-3666257e="" class="gi-item-content-description body5">Ofrece una
                                        impresionante autonomía de hasta 615 km.</div>
                                </div>
                            </div>
                            <div data-v-3666257e="" class="gi-item-icon ltr">
                                <svg data-v-3666257e="" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle data-v-3666257e="" cx="12" cy="12" r="11"></circle>
                                    <path data-v-3666257e=""
                                        d="M0.5 12C0.5 5.64873 5.64873 0.5 12 0.5C18.3513 0.5 23.5 5.64873 23.5 12C23.5 18.3513 18.3513 23.5 12 23.5C5.64873 23.5 0.5 18.3513 0.5 12Z"
                                        stroke="#FFF4E2"></path>
                                    <path data-v-3666257e=""
                                        d="M6.60059 12H12.0006M17.4006 12H12.0006M12.0006 12V6M12.0006 12V18"
                                        stroke="#FFF4E2"></path>
                                </svg>
                            </div>
                        </div>
                        <div data-v-3666257e="" data-v-1ee823e9="" class="gi-item new-gi-item gi-content-item">
                            <div data-v-3666257e="" class="gi-item-image">
                                <picture data-v-0760dcc5="" data-v-3666257e="" class="picture responsive-image">
                                    <source data-v-0760dcc5=""
                                        srcset="{{ URL::asset('assets/images/modelos/7X/1745917566-chassis.avif')}}"
                                        media="(min-width: 992px)"><img data-v-0760dcc5=""
                                        src="{{ URL::asset('assets/images/modelos/7X/1745917566-group-1739332045.avif')}}"
                                        loading="lazy" alt="">
                                </picture>
                                <div data-v-3666257e="" class="gi-item-image-footer h5 ltr">
                                    <span data-v-3666257e="">Suspensión frontal de doble horquilla + suspensión trasera
                                        independiente multilink</span></div>
                            </div>
                            <div data-v-3666257e="" class="gi-item-content" style="display: none;">
                                <div data-v-3666257e="" class="content-wrapper">
                                    <div data-v-3666257e="" class="gi-item-content-title h5">Suspensión frontal de doble
                                        horquilla + suspensión trasera independiente multilink</div>
                                    <div data-v-3666257e="" class="gi-item-content-description body5">Diseñado para un
                                        manejo preciso y estable.</div>
                                </div>
                            </div>
                            <div data-v-3666257e="" class="gi-item-icon ltr"><svg data-v-3666257e="" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle data-v-3666257e="" cx="12" cy="12" r="11"></circle>
                                    <path data-v-3666257e=""
                                        d="M0.5 12C0.5 5.64873 5.64873 0.5 12 0.5C18.3513 0.5 23.5 5.64873 23.5 12C23.5 18.3513 18.3513 23.5 12 23.5C5.64873 23.5 0.5 18.3513 0.5 12Z"
                                        stroke="#FFF4E2"></path>
                                    <path data-v-3666257e=""
                                        d="M6.60059 12H12.0006M17.4006 12H12.0006M12.0006 12V6M12.0006 12V18"
                                        stroke="#FFF4E2"></path>
                                </svg></div>
                        </div>
                        <div data-v-3666257e="" data-v-1ee823e9="" class="gi-item new-gi-item gi-content-item">
                            <div data-v-3666257e="" class="gi-item-image">
                                <picture data-v-0760dcc5="" data-v-3666257e="" class="picture responsive-image">
                                    <source data-v-0760dcc5=""
                                        srcset="{{ URL::asset('assets/images/modelos/7X/1745917566-rectangle-46228960.avif')}}"
                                        media="(min-width: 992px)"><img data-v-0760dcc5=""
                                        src="{{ URL::asset('assets/images/modelos/7X/1745917567-group-1739332046.avif')}}"
                                        loading="lazy" alt="">
                                </picture>
                                <div data-v-3666257e="" class="gi-item-image-footer h5 ltr"><span
                                        data-v-3666257e="">Suspensión de aire ZEEKR magic carpet </span></div>
                            </div>
                            <div data-v-3666257e="" class="gi-item-content" style="display: none;">
                                <div data-v-3666257e="" class="content-wrapper">
                                    <div data-v-3666257e="" class="gi-item-content-title h5">Suspensión de aire ZEEKR
                                        magic carpet </div>
                                    <div data-v-3666257e="" class="gi-item-content-description body5">Mayor comodidad
                                        con amortiguación adaptativa y absorción de impactos, perfecta para carretera
                                    </div>
                                </div>
                            </div>
                            <div data-v-3666257e="" class="gi-item-icon ltr"><svg data-v-3666257e="" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle data-v-3666257e="" cx="12" cy="12" r="11"></circle>
                                    <path data-v-3666257e=""
                                        d="M0.5 12C0.5 5.64873 5.64873 0.5 12 0.5C18.3513 0.5 23.5 5.64873 23.5 12C23.5 18.3513 18.3513 23.5 12 23.5C5.64873 23.5 0.5 18.3513 0.5 12Z"
                                        stroke="#FFF4E2"></path>
                                    <path data-v-3666257e=""
                                        d="M6.60059 12H12.0006M17.4006 12H12.0006M12.0006 12V6M12.0006 12V18"
                                        stroke="#FFF4E2"></path>
                                </svg></div>
                        </div>
                    </div>
                </section>
                <script>
                      $(document).ready(function () {
                        $(".gi-item-icon.ltr").on("click", function () {
                        var parentItem = $(this).closest(".gi-item");
                        var content = parentItem.find(".gi-item-content");
                        var icon = $(this).find("svg");

                        // Cerrar todos los demás
                        $(".gi-item-content").not(content).fadeOut(300);
                        $(".gi-item-icon svg").not(icon).each(function () {
                            // Resetear a "+"
                            $(this).find(".x-line").remove();
                            if (!$(this).find(".plus-path").length) {
                            $(this).append(`
                                <path class="plus-path" d="M6.6 12H12M17.4 12H12M12 12V6M12 12V18" stroke="#FFF4E2"></path>
                            `);
                            }
                        });

                        // Toggle actual
                        content.fadeToggle(300, function () {
                            if (content.is(":visible")) {
                            // Mostrar X → quitamos el "+"
                            icon.find(".plus-path").remove();
                            icon.append(`
                                <line class="x-line" x1="7" y1="7" x2="17" y2="17" stroke="#FFF4E2" stroke-width="2"></line>
                                <line class="x-line" x1="17" y1="7" x2="7" y2="17" stroke="#FFF4E2" stroke-width="2"></line>
                            `);
                            } else {
                            // Volver a "+"
                            icon.find(".x-line").remove();
                            icon.append(`
                                <path class="plus-path" d="M6.6 12H12M17.4 12H12M12 12V6M12 12V18" stroke="#FFF4E2"></path>
                            `);
                            }
                        });
                        });
                    });
                </script>
                <section data-v-5395e968="" class="carousel1 dark" index="7" __typename="CarouselV1Record">
                    <div data-v-5395e968="" class="carousel1-header">
                        <div data-v-5395e968="" class="carousel1-header-tagline h5">Cabina inteligente</div>
                        <div data-v-5395e968="" class="carousel1-header-title h3">Plataforma Flagship Cockpit Computing
                        </div>
                    </div>
                    <div data-v-5395e968="" class="carousel1-main">
                        <div data-v-5395e968=""
                            class="swiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                            <div class="swiper-wrapper" style="transform: translate3d(0px, 0px, 0px);">
                                <div data-v-5395e968="" class="swiper-slide swiper-slide-active swiper-slide"
                                    style="margin-right: 24px;">
                                    <div data-v-5395e968="" class="slide-image">
                                        <picture data-v-0760dcc5="" data-v-5395e968="" class="picture responsive-image">
                                            <img data-v-0760dcc5=""
                                                src="{{ URL::asset('assets/images/modelos/7X/1745917564-csd.avif')}}"
                                                loading="lazy" alt=""></picture>
                                    </div>
                                    <div data-v-5395e968="" class="slide-title h5">Consola Central Con Pantalla</div>
                                    <pre data-v-5395e968="" class="slide-description body5">Pantalla led de 16" con resolución 3.5k, ofrece visibilidad y control del vehículo en un solo lugar. 
</pre>
                                </div>
                                <div data-v-5395e968="" class="swiper-slide swiper-slide-next swiper-slide"
                                    style="margin-right: 24px;">
                                    <div data-v-5395e968="" class="slide-image">
                                        <picture data-v-0760dcc5="" data-v-5395e968="" class="picture responsive-image">
                                            <img data-v-0760dcc5=""
                                                src="{{ URL::asset('assets/images/modelos/7X/1745917566-8295-chip.avif')}}"
                                                loading="lazy" alt=""></picture>
                                    </div>
                                    <div data-v-5395e968="" class="slide-title h5">Chip Qualcomm Snapdragon 8295</div>
                                    <pre data-v-5395e968=""
                                        class="slide-description body5">Este chip de última generación, de grado automotriz, ofrece un alto rendimiento y capacidades de inteligencia artificial para que todo funcione de forma rápida y fluida dentro del vehículo.</pre>
                                    
                                </div>
                                <div data-v-5395e968="" class="swiper-slide" style="margin-right: 24px;">
                                    <div data-v-5395e968="" class="slide-image">
                                        <picture data-v-0760dcc5="" data-v-5395e968="" class="picture responsive-image">
                                            <img data-v-0760dcc5=""
                                                src="{{ URL::asset('assets/images/modelos/7X/1745917567-ar-hud.avif')}}"
                                                loading="lazy" alt=""></picture>
                                    </div>
                                    <div data-v-5395e968="" class="slide-title h5">HUD de 36"</div>
                                    <pre data-v-5395e968=""
                                        class="slide-description body5">AR-HUD de 36.2" (12,000 nits) para una claridad visual incomparable, indicaciones claras y avisos oportunos.</pre>
                                    
                                </div>
                                <div data-v-5395e968="" class="swiper-slide" style="margin-right: 24px;">
                                    <div data-v-5395e968="" class="slide-image">
                                        <picture data-v-0760dcc5="" data-v-5395e968="" class="picture responsive-image">
                                            <img data-v-0760dcc5=""
                                                src="{{ URL::asset('assets/images/modelos/7X/1745917565-8295-chip-1.avif')}}"
                                                loading="lazy" alt=""></picture>
                                    </div>
                                    <div data-v-5395e968="" class="slide-title h5">ZEEKR Sound Pro
                                    </div>
                                    <pre data-v-5395e968=""
                                        class="slide-description body5">Sistema de audio Sound Pro, cuenta con  21 bocinas y 7.1.4 canales para brindar una experiencia de audio premium.</pre>
                                    
                                </div>
                                <div data-v-5395e968="" class="swiper-slide" style="margin-right: 24px;">
                                    <div data-v-5395e968="" class="slide-image">
                                        <picture data-v-0760dcc5="" data-v-5395e968="" class="picture responsive-image">
                                            <img data-v-0760dcc5=""
                                                src="{{ URL::asset('assets/images/modelos/7X/1745917566-driver-s-headrest-audio-system.avif')}}"
                                                loading="lazy" alt=""></picture>
                                    </div>
                                    <div data-v-5395e968="" class="slide-title h5">Bocinas en el reposacabezas del
                                        conductor</div>
                                    <pre data-v-5395e968=""
                                        class="slide-description body5">Los altavoces del reposacabezas permiten alertas de navegación aisladas mientras mantienen el audio de entretenimiento en otras zonas.</pre>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <section data-v-5395e968=""></section>
                </section>
                <style>
                               
                </style>
                <section data-v-2a4eed68="" class="service light" index="8" __typename="ServiceV1Record" id="service-magic-space">
                    <div data-v-2a4eed68="" class="service-title h3">Magic Space</div>
                    <div data-v-2a4eed68="" class="service-main">
                        <div data-v-2a4eed68="" class="swiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                            <div class="swiper-wrapper" style="transform: translate3d(0px, 0px, 0px);">
                                <div data-v-2a4eed68="" class="swiper-slide swiper-slide-active swiper-slide" style="width: 1857px; margin-right: 24px;">
                                    <div data-v-2a4eed68="" class="slide-image">
                                        <picture data-v-0760dcc5="" data-v-2a4eed68="" class="picture responsive-image">
                                            <source data-v-0760dcc5=""
                                                srcset="{{ URL::asset('assets/images/modelos/7X/1749114286-space-pc.avif')}}"
                                                media="(min-width: 992px)">
                                            <source data-v-0760dcc5=""
                                                srcset="{{ URL::asset('assets/images/modelos/7X/1749114287-space-pad.avif')}}"
                                                media="(min-width: 576px)"><img data-v-0760dcc5=""
                                                src="{{ URL::asset('assets/images/modelos/7X/1749114288-space-mobile.avif')}}"
                                                loading="lazy" alt="">
                                        </picture>
                                        
                                    </div>

                                    <div data-v-2a4eed68="" class="service-items mobile">
                                        <div data-v-2a4eed68="" class="item active">
                                            <div data-v-2a4eed68="" class="item-info">
                                                <div data-v-2a4eed68="" class="item-info-title h5">La mejor experiencia
                                                    en su clase s</div>
                                                <div data-v-2a4eed68="" class="item-info-description body5">El más
                                                    espacioso en su clase. Cada asiento es una experiencia VIP.</div>
                                                
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div data-v-2a4eed68="" class="swiper-slide swiper-slide-next swiper-slide" aria-busy=""style="width: 1857px; margin-right: 24px;">
                                    <div data-v-2a4eed68="" class="slide-image">
                                        <picture data-v-0760dcc5="" data-v-2a4eed68="" class="picture responsive-image">
                                            <img data-v-0760dcc5=""
                                                src="{{ URL::asset('assets/images/modelos/7X/1745917564-rectangle-46228892.avif')}}"
                                                loading="lazy" alt="">
                                            </picture>
                                    </div>
                                    <div data-v-2a4eed68="" class="service-items mobile">
                                        <div data-v-2a4eed68="" class="item active">
                                            <div data-v-2a4eed68="" class="item-info">
                                                <div data-v-2a4eed68="" class="item-info-title h5">Convierte el asiento
                                                    frontal del pasajero en una cómoda cama</div>
                                                <div data-v-2a4eed68="" class="item-info-description body5">El asiento
                                                    del pasajero delantero se reclina completamente (85°) y se conecta
                                                    con los asientos traseros para formar una cama, ideal para descansar
                                                    durante viajes largos.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div data-v-2a4eed68="" class="swiper-slide" style="width: 1857px; margin-right: 24px;">
                                    <div data-v-2a4eed68="" class="slide-image">
                                        <picture data-v-0760dcc5="" data-v-2a4eed68="" class="picture responsive-image">
                                            <img data-v-0760dcc5=""
                                                src="{{ URL::asset('assets/images/modelos/7X/1745917566-rectangle-46228893.avif')}}"
                                                loading="lazy" alt=""></picture>
                                    </div>
                                    <div data-v-2a4eed68="" class="service-items mobile">
                                        <div data-v-2a4eed68="" class="item active">
                                            <div data-v-2a4eed68="" class="item-info">
                                                <div data-v-2a4eed68="" class="item-info-title h5">Amplio espacio de
                                                    cajuela. Capacidad máxima de 1978 L</div>
                                                <div data-v-2a4eed68="" class="item-info-description body5">Con los
                                                    asientos traseros plegados, la cajuela se expande hasta una enorme
                                                    capacidad de 1978 litros, permitiendo acomodar equipaje grande y
                                                    equipo para actividades al aire libre.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div data-v-2a4eed68="" class="service-items desktop">
                        <div data-v-2a4eed68="" class="item active">
                            <div data-v-2a4eed68="" class="item-info">
                                <div data-v-2a4eed68="" class="item-info-title h5">La mejor experiencia en su clase
                                </div>
                                <div data-v-2a4eed68="" class="item-info-description body5">El más espacioso en su
                                    clase. Cada asiento es una experiencia VIP.</div>
                            </div>
                        </div>
                        <div data-v-2a4eed68="" class="item">
                            <div data-v-2a4eed68="" class="item-info">
                                <div data-v-2a4eed68="" class="item-info-title h5">Convierte el asiento frontal del
                                    pasajero en una cómoda cama</div>
                                <div data-v-2a4eed68="" class="item-info-description body5">El asiento del pasajero
                                    delantero se reclina completamente (85°) y se conecta con los asientos traseros para
                                    formar una cama, ideal para descansar durante viajes largos.</div>
                            </div>
                        </div>
                        <div data-v-2a4eed68="" class="item">
                            <div data-v-2a4eed68="" class="item-info">
                                <div data-v-2a4eed68="" class="item-info-title h5">Amplio espacio de cajuela. Capacidad
                                    máxima de 1978 L</div>
                                <div data-v-2a4eed68="" class="item-info-description body5">Con los asientos traseros
                                    plegados, la cajuela se expande hasta una enorme capacidad de 1978 litros,
                                    permitiendo acomodar equipaje grande y equipo para actividades al aire libre.</div>
                                
                            </div>
                        </div>
                    </div>
                </section>
                <script>
                jQuery(function($){
                    var $sec = $('#service-magic-space');
                    var swiperEl = $sec.find('.swiper')[0];

                    var checkSwiper = setInterval(function() {
                        if (swiperEl && swiperEl.swiper) {
                            clearInterval(checkSwiper);
                            var swiper = swiperEl.swiper;

                            var $desktopItems = $sec.find('.service-items.desktop .item');
                            var $mobileItems = $sec.find('.service-items.mobile .item');

                            // Inicial
                            $desktopItems.removeClass('active').hide();
                            $desktopItems.eq(swiper.realIndex).addClass('active').show();

                            // $mobileItems.removeClass('active');
                            // $mobileItems.eq(swiper.realIndex).addClass('active');

                            swiper.on('slideChange', function() {
                                var real = swiper.realIndex;

                                // Desktop
                                $desktopItems.removeClass('active').hide();
                                $desktopItems.eq(real).addClass('active').show();

                                // Móvil
                                // $mobileItems.removeClass('active');
                                // $mobileItems.eq(real).addClass('active');

                                console.log("Clase active actualizada en móvil y escritorio. realIndex:", real);
                            });
                        }
                    }, 100);
                });

                </script>




                <section data-v-5395e968="" class="carousel1 light-grey" index="9" __typename="CarouselV1Record">
                    <div data-v-5395e968="" class="carousel1-header">
                        <div data-v-5395e968="" class="carousel1-header-tagline h5">Seguridad Integral</div>
                        <div data-v-5395e968="" class="carousel1-header-title h3">Sistema de seguridad de 720° para
                            protección en cualquier escenario</div>
                    </div>
                    <div data-v-5395e968="" class="carousel1-main">
                        <div data-v-5395e968=""
                            class="swiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                            <div class="swiper-wrapper" style="transform: translate3d(0px, 0px, 0px);">
                                <div data-v-5395e968="" class="swiper-slide swiper-slide-active swiper-slide"
                                    style="margin-right: 24px;">
                                    <div data-v-5395e968="" class="slide-image">
                                        <picture data-v-0760dcc5="" data-v-5395e968="" class="picture responsive-image">
                                            <img data-v-0760dcc5=""
                                                src="{{ URL::asset('assets/images/modelos/7X/1745917565-csd-1.avif')}}"
                                                loading="lazy" alt=""></picture>
                                    </div>
                                    <div data-v-5395e968="" class="slide-title h5">Sistema integral de bolsas de aire
                                    </div>
                                    <pre data-v-5395e968="" class="slide-description body5">El vehículo cuenta con un amplio equipamiento de seguridad, que incluye siete bolsas de aire y brinda una sólida protección para todos los pasajeros.
                                    </pre>
                                </div>
                                <div data-v-5395e968="" class="swiper-slide swiper-slide-next swiper-slide"
                                    style="margin-right: 24px;">
                                    <div data-v-5395e968="" class="slide-image">
                                        <picture data-v-0760dcc5="" data-v-5395e968="" class="picture responsive-image">
                                            <img data-v-0760dcc5=""
                                                src="{{ URL::asset('assets/images/modelos/7X/1745917566-.avif')}}"
                                                loading="lazy" alt=""></picture>
                                    </div>
                                    <div data-v-5395e968="" class="slide-title h5">Estructura de seguridad con
                                        carrocería blindada en forma de domo</div>
                                    <pre data-v-5395e968=""
                                        class="slide-description body5">Absorbe la energía del impacto, garantizando la seguridad de los pasajeros y la batería.</pre>
                                    
                                </div>
                                <div data-v-5395e968="" class="swiper-slide" style="margin-right: 24px;">
                                    <div data-v-5395e968="" class="slide-image">
                                        <picture data-v-0760dcc5="" data-v-5395e968="" class="picture responsive-image">
                                            <img data-v-0760dcc5=""
                                                src="{{ URL::asset('assets/images/modelos/7X/1745917565-one-piece-die-cast-rear-end.avif')}}"
                                                loading="lazy" alt=""></picture>
                                    </div>
                                    <div data-v-5395e968="" class="slide-title h5">Carrocería trasera de aluminio
                                        fundido en una sola pieza</div>
                                    <pre data-v-5395e968=""
                                        class="slide-description body5">Mejora la rigidez, reduce en un 16 % la deformación por impactos traseros y minimiza el ruido.</pre>
                                    
                                </div>
                                <div data-v-5395e968="" class="swiper-slide" style="margin-right: 24px;">
                                    <div data-v-5395e968="" class="slide-image">
                                        <picture data-v-0760dcc5="" data-v-5395e968="" class="picture responsive-image">
                                            <img data-v-0760dcc5=""
                                                src="{{ URL::asset('assets/images/modelos/7X/1745917566-decagonal-battery-crash-protection-structure.avif')}}"
                                                loading="lazy" alt=""></picture>
                                    </div>
                                    <div data-v-5395e968="" class="slide-title h5">Sistema de protección de la batería
                                        ten-grid</div>
                                    <pre data-v-5395e968=""
                                        class="slide-description body5">Soporta impactos laterales de hasta 75 toneladas, protegiendo la batería.</pre>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <section data-v-5395e968=""></section>
                </section>
            </section>




@endsection


@section('js')
<script>
$(document).ready(function() {
    function updateColorText(containerSelector) {
        var activeColor = $(containerSelector).find(".cs-content-header-car-switch-category-color-wrapper-selector-item.actived").data("color-name");
        var tabName = $(".cs-content-header-car-switch-category-interior-exterior-item.actived").data("color-name");
        $(".cs-content-header-car-switch-color-name span:first").text(tabName);
        $(".cs-content-header-car-switch-color-name span:last").text(activeColor);
    }

    function showMainImage(tabIndex, imgIndex) {
        // Ocultamos todos los contenedores y mostramos el tab activo
        $(".cs-content-main").hide().eq(tabIndex).show();
        // Ocultamos todas las imágenes dentro del tab activo y mostramos la seleccionada
        $(".cs-content-main").eq(tabIndex).find(".picture").hide().eq(imgIndex).show();
    }

    // Tab click (Interior / Exterior)
    $(".cs-content-header-car-switch-category-interior-exterior-item").on("click", function() {
        $(this).siblings().removeClass("actived");
        $(this).addClass("actived");
        var index = $(this).index(); // 0=Exterior, 1=Interior
        $(".cs-content-header-car-switch-category-color-wrapper-selector").removeClass("actived");
        if(index === 0) {
            $("#exterior-colors").addClass("actived");
            $("#exterior-colors .cs-content-header-car-switch-category-color-wrapper-selector-item").removeClass("actived").first().addClass("actived");
            showMainImage(0, 0);
            updateColorText("#exterior-colors");
        } else {
            $("#interior-colors").addClass("actived");
            $("#interior-colors .cs-content-header-car-switch-category-color-wrapper-selector-item").removeClass("actived").first().addClass("actived");
            showMainImage(1, 0);
            updateColorText("#interior-colors");
        }
    });

    // Color click
    $(".cs-content-header-car-switch-category-color-wrapper-selector-item").on("click", function() {
        $(this).siblings().removeClass("actived");
        $(this).addClass("actived");

        var parentSelector = $(this).closest(".cs-content-header-car-switch-category-color-wrapper-selector");
        updateColorText(parentSelector);

        var tabIndex = $("#exterior-colors").hasClass("actived") ? 0 : 1;
        var imgIndex = $(this).data("img-index");
        $("circle.selection-border").attr("stroke", "#FFFFFF"); 
        $(this).find("circle.selection-border").attr({
            stroke: "#FF5841",
            "stroke-width": 3
        });
        console.log(tabIndex, imgIndex);
        showMainImage(tabIndex, imgIndex);
    });

    // Inicialización
    updateColorText("#exterior-colors");
    showMainImage(0,0);
});





</script>
@endsection


@section('modal')
<style>
    /* Estilos generales para todos los modales */
.modal-swiper {
    display: none; 
    position: fixed;
    top: 0; 
    left: 0;
    width: 100%; 
    height: 100%;
    background: rgba(0, 0, 0, 1); 
    z-index: 9999;
    justify-content: center;
    align-items: center;
    display: flex;    
    padding: 20px;
    box-sizing: border-box;
}

/* Contenedor del swiper dentro del modal */
.modal-swiper .swiper-container {
    width: 100%;
    max-width: 900px;
    height: auto;
    position: relative;
    overflow: hidden;
    box-sizing: border-box;
}

/* Botón cerrar */
.modal-swiper button {
    position: absolute;
    top: 15px;
    right: 15px;
    font-size: 2rem;
    background: none;
    border: none;
    color: white;
    cursor: pointer;
    z-index: 10000;
    background: #ed8733;
}

/* Imagenes centradas */
.modal-swiper .swiper-slide img {
    width: 100%;
    height: auto;
    object-fit: contain;
}

/* Paginación blanca */
.modal-swiper .swiper-pagination-bullet {
    background: white;
}

.modal-swiper .swiper-button-next,
.modal-swiper .swiper-button-prev {
    color: #ed8733;
}

/* Swiper botones next/prev */
.swiper-button-next,
.swiper-button-prev {
    color: #ed8733 ;
}

/* Paginación */
.swiper-pagination-bullet {
    background: #ed8733 ;
}


</style>

<!-- Modal -->
<div id="carousel-modal" class="modal-swiper" style="display: none;">
    <div class="swiper-container" id="mySwiper">
        <button id="close-carousel">&times;</button>
        <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="{{ URL::asset('assets/images/modelos/7X/1745917579-intelligent-sensor-automatic-door.avif')}}" alt=""></div>
            <div class="swiper-slide"><img src="{{ URL::asset('assets/images/modelos/7X/1745917573-intelligent-sensor-automatic-door.avif')}}" alt=""></div>
            <div class="swiper-slide"><img src="{{ URL::asset('assets/images/modelos/7X/1745917578-11.avif')}}" alt=""></div>
            <div class="swiper-slide"><img src="{{ URL::asset('assets/images/modelos/7X/1745917572-zeekrx_exterior_main_tab.avif')}}" alt=""></div>
        </div>
        <!-- Paginación -->
        <div class="swiper-pagination"></div>
        <!-- Botones -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</div>

<div id="carousel-exterior" class="modal-swiper" style="display: none;">
    <div class="swiper-container" id="swiper-exterior">
        <button id="close-carousel-ext">&times;</button>
        <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="{{ URL::asset('assets/images/modelos/7X/1749118363-second-row-seats-gray-black.avif')}}" alt=""></div>
            <div class="swiper-slide"><img src="{{ URL::asset('assets/images/modelos/7X/1749118363-25eu_lhd_7x_int_36.avif')}}" alt=""></div>
            <div class="swiper-slide"><img src="{{ URL::asset('assets/images/modelos/7X/1749118362-25eu_lhd_7x_int_30.avif')}}" alt=""></div>
            <div class="swiper-slide"><img src="{{ URL::asset('assets/images/modelos/7X/1749118362-25eu_lhd_7x_int_38.avif')}}" alt=""></div>
            <div class="swiper-slide"><img src="{{ URL::asset('assets/images/modelos/7X/1749118363-rear-seat-black.avif')}}" alt=""></div>
            <div class="swiper-slide"><img src="{{ URL::asset('assets/images/modelos/7X/1749118362-25eu_lhd_7x_int_25.avif')}}" alt=""></div>
        </div>
        <!-- Paginación -->
        <div class="swiper-pagination"></div>
        <!-- Botones -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</div>

<script>
$(document).ready(function () {
    // Inicializar Swiper
    var swiper = new Swiper("#mySwiper", {
        loop: true,
        pagination: { el: ".swiper-pagination", clickable: true },
        navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" }
    });

    // Abrir modal desde cualquier botón
    $(".open-carousel").on("click", function() {
        var startIndex = $(this).data("start-slide") || 0;
        $("#carousel-modal").fadeIn();
        swiper.slideToLoop(startIndex, 0); // inicia en la slide deseada
        swiper.update(); // actualizar dimensiones
    });

    // Cerrar modal
    $("#close-carousel").on("click", function() {
        $("#carousel-modal").fadeOut();
    });

    //Exterior
    // Inicializar Swiper
    var swiperExt = new Swiper("#swiper-exterior", {
        loop: true,
        pagination: { el: ".swiper-pagination", clickable: true },
        navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" }
    });

    // Abrir modal desde cualquier botón
    $(".open-exterior").on("click", function() {
        console.log("Botón exterior clickeado");
        var startIndex = $(this).data("start-slide") || 0;
        $("#carousel-exterior").fadeIn();
        swiperExt.slideToLoop(startIndex, 0); // inicia en la slide deseada
        swiperExt.update(); // actualizar dimensiones
    });

    // Cerrar modal
    $("#close-carousel-ext").on("click", function() {
        $("#carousel-exterior").fadeOut();
    });

});


</script>

{{-- <div>
    <div class="zk-modal-root">
        <div class="zk-modal-mask" style="display: none; visibility: hidden"></div>
        <div tabindex="-1" class="zk-modal-wrap content-grid-full-modal" role="dialog" style="display: none; visibility: hidden">
            <div class="zk-modal" role="document" style="width: 100%; transform-origin: 640px 497px;">
                <div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
                </div>
                <div class="zk-modal-content"><button type="button" aria-label="Close" class="zk-modal-close"><span
                            class="zk-modal-close-x"><svg data-v-b99c818c="" width="48" height="48" viewBox="0 0 48 48"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle data-v-b99c818c="" opacity="0.7" cx="24" cy="24" r="24" fill="#232323"></circle>
                                <path data-v-b99c818c=""
                                    d="M16.5348 32.8671L15.1348 31.4671L22.6014 24.0005L15.1348 16.5338L16.5348 15.1338L24.0014 22.6005L31.4681 15.1338L32.8681 16.5338L25.4014 24.0005L32.8681 31.4671L31.4681 32.8671L24.0014 25.4005L16.5348 32.8671Z"
                                    fill="white"></path>
                            </svg></span></button><!---->
                    <div class="zk-modal-body">
                        <div data-v-b20a0121="" data-v-b99c818c="" class="modal">
                            <div data-v-b20a0121="" class="modal-content">
                                <div data-v-b20a0121="" class="modal-content-title h3 ltr">Zeekr 7X</div>
                                <div data-v-b20a0121="" class="swiper swiper-initialized swiper-horizontal swiper-backface-hidden"
                                    dir="ltr">
                                    <div class="swiper-wrapper" style="transition-duration: 0ms; transform: translate3d(-1176px, 0px, 0px); transition-delay: 0ms;">
                                        <div data-v-b20a0121="" class="swiper-slide" style="margin-right: 24px;">
                                            <div data-v-b20a0121="" class="slide-image">
                                                <picture data-v-0760dcc5="" data-v-b20a0121=""
                                                    class="picture responsive-image"><!----><!----><img
                                                        data-v-0760dcc5=""
                                                        src="{{ URL::asset('assets/images/modelos/7X/1749118363-second-row-seats-gray-black.jpg')}}"
                                                        loading="lazy" alt=""></picture>
                                            </div><!---->
                                        </div>
                                        <div data-v-b20a0121="" class="swiper-slide swiper-slide-prev swiper-slide"
                                            style="margin-right: 24px;">
                                            <div data-v-b20a0121="" class="slide-image">
                                                <picture data-v-0760dcc5="" data-v-b20a0121=""
                                                    class="picture responsive-image"><!----><!----><img
                                                        data-v-0760dcc5=""
                                                        src="{{ URL::asset('assets/images/modelos/7X/1749118363-25eu_lhd_7x_int_36.jpg')}}"
                                                        loading="lazy" alt=""></picture>
                                            </div><!---->
                                        </div>
                                        <div data-v-b20a0121="" class="swiper-slide swiper-slide-active swiper-slide"
                                            style="margin-right: 24px;">
                                            <div data-v-b20a0121="" class="slide-image">
                                                <picture data-v-0760dcc5="" data-v-b20a0121=""
                                                    class="picture responsive-image"><!----><!----><img
                                                        data-v-0760dcc5=""
                                                        src="{{ URL::asset('assets/images/modelos/7X/1749118362-25eu_lhd_7x_int_30.jpg')}}"
                                                        loading="lazy" alt=""></picture>
                                            </div><!---->
                                        </div>
                                        <div data-v-b20a0121="" class="swiper-slide swiper-slide-next swiper-slide"
                                            style="margin-right: 24px;">
                                            <div data-v-b20a0121="" class="slide-image">
                                                <picture data-v-0760dcc5="" data-v-b20a0121=""
                                                    class="picture responsive-image"><!----><!----><img
                                                        data-v-0760dcc5=""
                                                        src="{{ URL::asset('assets/images/modelos/7X/1749118362-25eu_lhd_7x_int_38.jpg')}}"
                                                        loading="lazy" alt=""></picture>
                                            </div><!---->
                                        </div>
                                        <div data-v-b20a0121="" class="swiper-slide" style="margin-right: 24px;">
                                            <div data-v-b20a0121="" class="slide-image">
                                                <picture data-v-0760dcc5="" data-v-b20a0121=""
                                                    class="picture responsive-image"><!----><!----><img
                                                        data-v-0760dcc5=""
                                                        src="{{ URL::asset('assets/images/modelos/7X/1749118363-rear-seat-black.jpg')}}"
                                                        loading="lazy" alt=""></picture>
                                            </div><!---->
                                        </div>
                                        <div data-v-b20a0121="" class="swiper-slide" style="margin-right: 24px;">
                                            <div data-v-b20a0121="" class="slide-image">
                                                <picture data-v-0760dcc5="" data-v-b20a0121=""
                                                    class="picture responsive-image"><!----><!----><img
                                                        data-v-0760dcc5=""
                                                        src="{{ URL::asset('assets/images/modelos/7X/1749118362-25eu_lhd_7x_int_25.jpg')}}"
                                                        loading="lazy" alt=""></picture>
                                            </div><!---->
                                        </div>
                                    </div><!----><!----><!---->
                                </div>
                            </div>
                            <div data-v-b20a0121="" class="swiper-scrollbar-wrapper">
                                <div data-v-980a8e0c="" data-v-b20a0121="" class="swiper-scrollbar"
                                    style="--length: 6; --left: 0.3333333333333333;">
                                    <div data-v-980a8e0c="" class="swiper-scrollbar-thumb ltr"></div>
                                </div>
                            </div>
                            <div data-v-b20a0121="" class="swiper-navigation ltr"><svg data-v-b20a0121="" class="action"
                                    width="56" height="56" viewBox="0 0 56 56" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect data-v-b20a0121="" width="56" height="56" fill="#0F0F0F"></rect>
                                    <path data-v-b20a0121=""
                                        d="M28.7008 19.6001L20.3008 28.0001M20.3008 28.0001L28.7008 36.4001M20.3008 28.0001H37.1008"
                                        stroke="#FFF4E2" stroke-width="1.5"></path>
                                </svg><svg data-v-b20a0121="" class="action" width="56" height="56" viewBox="0 0 56 56"
                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect data-v-b20a0121="" width="56" height="56" fill="#0F0F0F"></rect>
                                    <path data-v-b20a0121=""
                                        d="M27.2992 36.3999L35.6992 27.9999M35.6992 27.9999L27.2992 19.5999M35.6992 27.9999H18.8992"
                                        stroke="#FFF4E2" stroke-width="1.5"></path>
                                </svg></div>
                        </div>
                    </div><!---->
                </div>
                <div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
                </div>
            </div>
        </div>
    </div>
</div> --}}
<script>
    // jQuery(function($) {
    //     var $modal = $('.zk-modal-root'); // Seleccionamos el modal
    //     var $mask = $modal.find('.zk-modal-mask');
    //     var $closeBtn = $modal.find('.zk-modal-close');

    //     // Abrir modal
    //     $('#openModalBtn').on('click', function() {
    //         console.log("Botón clickeado, abriendo modal");
    //         $modal.show();          // Mostrar modal
    //         $mask.show();           // Mostrar máscara
    //     });

    //     // Cerrar modal
    //     $closeBtn.on('click', function() {
    //         $modal.hide();
    //         $mask.hide();
    //     });

    //     // Cerrar al hacer clic fuera del contenido
    //     $mask.on('click', function() {
    //         $modal.hide();
    //         $mask.hide();
    //     });
    // });

</script>
@endsection