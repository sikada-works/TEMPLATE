/**
 * Example Block - Save Component
 *
 * @package {Vendor}\{PluginName}
 * @since 1.0.0
 */

import { useBlockProps, RichText } from '@wordpress/block-editor';

/**
 * Save component
 *
 * @param {Object} props Block props
 * @return {JSX.Element} Saved content
 */
export default function Save({ attributes }) {
    const blockProps = useBlockProps.save();
    const { content, heading } = attributes;

    return (
        <div {...blockProps}>
            {heading && (
                <h3 className="{plugin-slug}-block-heading">
                    {heading}
                </h3>
            )}
            <RichText.Content
                tagName="p"
                value={content}
                className="{plugin-slug}-block-content"
            />
        </div>
    );
}
