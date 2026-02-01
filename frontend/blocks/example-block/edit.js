/**
 * Example Block - Edit Component
 *
 * @package {Vendor}\{PluginName}
 * @since 1.0.0
 */

import { useBlockProps, InspectorControls, RichText } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

/**
 * Edit component
 *
 * @param {Object} props Block props
 * @return {JSX.Element} Edit component
 */
export default function Edit({ attributes, setAttributes }) {
    const blockProps = useBlockProps();
    const { content, heading } = attributes;

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Settings', '{plugin-text-domain}')}>
                    <TextControl
                        label={__('Heading', '{plugin-text-domain}')}
                        value={heading}
                        onChange={(value) => setAttributes({ heading: value })}
                        help={__('Optional heading for the block', '{plugin-text-domain}')}
                    />
                </PanelBody>
            </InspectorControls>
            <div {...blockProps}>
                {heading && (
                    <h3 className="{plugin-slug}-block-heading">
                        {heading}
                    </h3>
                )}
                <RichText
                    tagName="p"
                    value={content}
                    onChange={(value) => setAttributes({ content: value })}
                    placeholder={__('Enter your content here...', '{plugin-text-domain}')}
                    className="{plugin-slug}-block-content"
                />
            </div>
        </>
    );
}
