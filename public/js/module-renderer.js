import { ToastRenderer } from './modules/alert.js';
import { FormHandler } from './modules/Form.js';
import { TableManager } from './modules/Table.js';

window.App = {
    Toast           : new ToastRenderer(),
    Form            : FormHandler,
    TableManager    : TableManager
};
