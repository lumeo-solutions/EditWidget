/**
 * @description Extend magento/module-page-builder/view/adminhtml/web/js/form/element/html-code.js.
 * Handle the edit widget button state, the widget string parsing and the modal ajax call.
 * @author Cedrick Plante
 * @copyright 2024 Lumeo
 */

define([
    'Magento_PageBuilder/js/form/element/html-code',
    'ko',
], function (HtmlCode, ko) {
    'use strict';

    return HtmlCode.extend({
        defaults: {
            elementTmpl: 'Lumeo_EditWidget/form/element/html-code'
        },

        btnEditWidgetEnabled: ko.observable(false),
        cursorStart: 0,
        cursorEnd: 0,
        widget: {},

        /**
         * @function clickEditWidget
         * @description Open the edit widget modal with the widget attributes.
         * */
        clickEditWidget: function(){
            const url = new URL(this.editWidgetUrl);

            url.searchParams.append('field_id', this.uid);
            url.searchParams.append('cursor_start', this.cursorStart);
            url.searchParams.append('cursor_end', this.cursorEnd);

            Object.keys(this.widget).forEach((key) => {
                url.searchParams.append(key, this.widget[key]);
            });

            widgetTools.setEditMode(true);
            widgetTools.openDialog(url.toString());
        },

        /**
         * @function clickTextarea
         * @description Parse widget string on textarea click. Update the edit widget button state.
         * */
        clickTextarea: function(koObject, e){
            const textArea = e.currentTarget;
            const cursorPosition = textArea.selectionStart;
            const content = textArea.value;
            const widgetStringPositions = this._getWidgetStringPositions(content, cursorPosition);
            const isCursorInWidgetString = widgetStringPositions.length > 0;

            this.btnEditWidgetEnabled(isCursorInWidgetString);

            if(isCursorInWidgetString){
                const widgetString = content.substring(widgetStringPositions[0], widgetStringPositions[1]);
                this.widget = this._parseWidgetString(widgetString);
            }
        },

        onTextareaInput: function(e, data){
            this.value(data.target.value);
        },

        /**
         * @function _getWidgetStringPositions
         * @private
         * @param {String} content
         * @param {Number} cursorPosition
         * @return {Array}
         * @description Receive a string and a position.
         * Detect if the cursor is inside a widget string.
         * Return an empty array if we are not in a widget string.
         * Return an array with the start and end positions of the widget string
         * */
        _getWidgetStringPositions: function(content, cursorPosition){
            if(!content.include('{{widget')){
                return [];
            }

            for(let i = cursorPosition; i >= 0; i--){
                if(content[i] === '}' && content[i - 1] === '}'){
                    return [];
                }

                if(
                    content[i] === 't' &&
                    content[i - 1] === 'e' &&
                    content[i - 2] === 'g' &&
                    content[i - 3] === 'd' &&
                    content[i - 4] === 'i' &&
                    content[i - 5] === 'w' &&
                    content[i - 6] === '{' &&
                    content[i - 7] === '{'
                ){
                    for(let j = cursorPosition; j < content.length; j++){
                        if(content[j] === '}' && content[j + 1] === '}'){
                            this.cursorStart = i - 7;
                            this.cursorEnd = j + 2;

                            return [i + 1, j];
                        }
                    }
                }
            }

            return [];
        },

        /**
         * @function _parseWidgetString
         * @private
         * @param {String} widgetString
         * @return {Object}
         * @description Receive a widget string and return an object with the widget attributes and their values.
         * */
        _parseWidgetString: function(widgetString){
            const widget = {};

            if(widgetString){
                widgetString.split(' ').forEach((item) => {
                    if(item.include('=')){
                        const [key, value] = item.split('=');
                        widget[key] = value.replace(/"/g, '');
                    }
                });
            }

            return widget;
        }
    });
});
