/**
 * Example Block - Registration
 *
 * @package {Vendor}\{PluginName}
 * @since 1.0.0
 */

import { registerBlockType } from '@wordpress/blocks';
import edit from './edit';
import save from './save';
import metadata from './block.json';

/**
 * Register block type
 */
registerBlockType(metadata.name, {
    edit,
    save,
});
