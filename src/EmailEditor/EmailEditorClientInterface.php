<?php

namespace Brevo\EmailEditor;

use Brevo\EmailEditor\Requests\ConvertHtmlRequest;
use Brevo\EmailEditor\Types\ConvertHtmlResponse;
use Brevo\EmailEditor\Requests\CreateTemplateRequest;
use Brevo\EmailEditor\Types\CreateTemplateResponse;
use Brevo\EmailEditor\Requests\UpdateTemplateRequest;
use Brevo\EmailEditor\Types\UpdateTemplateResponse;

interface EmailEditorClientInterface
{
    /**
     * Convert email HTML into a design for Brevo's drag-and-drop editor, to preview or inspect the design or the normalizer report before saving. Nothing is saved. To save email HTML as an editable template, prefer sending the HTML directly as `html` to `POST /smtp/template/user-templates` or `PUT /smtp/template/user-templates/{templateId}`; it is converted the same way in that one call, and the large design does not have to be copied back. If you do save the result of this endpoint, pass `design` unmodified as `newsletterContent`. By default the HTML is first rewritten into shapes the converter understands; `normalizer` lists the changes and `notKept` lists what the editor cannot hold. Check the reply before saving: an unclosed brace named in `notKept.styleRules.warning` or an image dropped from a button (`normalizer.dropped`, move it to its own row) are worth fixing in the HTML before converting again; when saving, set `notKept.hidden` text as `previewText`. Mobile or dark-mode styles are not supported yet, and Outlook-only content is not kept. Hover effects and font imports are expected to be dropped.
     *
     * Example:
     * ```php
     * $client->emailEditor->convertHtml(
     *     new ConvertHtmlRequest([
     *         'html' => '<html><body><table><tr><td><h1>Welcome</h1><p>Thanks for joining.</p></td></tr></table></body></html>',
     *     ]),
     * );
     * ```
     *
     * @param ConvertHtmlRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ConvertHtmlResponse
     */
    public function convertHtml(ConvertHtmlRequest $request, ?array $options = null): ?ConvertHtmlResponse;

    /**
     * Create an email template in Brevo's drag-and-drop editor. To save email HTML as an editable template, send the HTML in `html`; it is converted to a drag-and-drop design in the same call, exactly like `POST /smtp/template/convert-html`. There is no need to convert it first and copy the design back, which can cut off or alter a long design. Alternatively, send a design returned by the HTML conversion, unmodified, in `newsletterContent`. Send `html` or `newsletterContent`, not both; with neither, an empty template is created. Returns the ID of the new template, which can be opened and edited at `https://app.brevo.com/templates/email/edit/{id}`. When `html` was sent, the reply has `conversion` (`lost`, `normalizer`, `notKept`). Check it before relying on the template: simplify any part listed in `lost` (a URL that only gained `https://` is fine), close an unclosed brace named in `notKept.styleRules.warning`, move an image dropped from a button (`normalizer.dropped`) to its own row, and set `notKept.hidden` text as `previewText`, then update the template with `PUT /smtp/template/user-templates/{templateId}`. Mobile or dark-mode styles are not supported yet, and Outlook-only content is not kept. Hover effects and font imports are expected to be dropped. For a code-only template that keeps the HTML as written, use `POST /smtp/templates` instead.
     *
     * Example:
     * ```php
     * $client->emailEditor->createTemplate(
     *     new CreateTemplateRequest([
     *         'name' => 'Welcome email',
     *     ]),
     * );
     * ```
     *
     * @param CreateTemplateRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateTemplateResponse
     */
    public function createTemplate(CreateTemplateRequest $request, ?array $options = null): ?CreateTemplateResponse;

    /**
     * Update an existing drag-and-drop email template, for example one created with `POST /smtp/template/user-templates`. Only the fields sent are changed. To replace the design with email HTML, send the HTML in `html`; it is converted to a drag-and-drop design in the same call, exactly like `POST /smtp/template/convert-html`. There is no need to convert it first and copy the design back, which can cut off or alter a long design. Alternatively, send a design returned by the HTML conversion, unmodified, in `newsletterContent`. Send `html` or `newsletterContent`, not both. Either one replaces the whole design, the HTML is rebuilt from it, and it only works for drag-and-drop templates without an A/B test or multiple languages. When `html` was sent, the reply has `conversion` (`lost`, `normalizer`, `notKept`). Check it before relying on the template: simplify any part listed in `lost` (a URL that only gained `https://` is fine), close an unclosed brace named in `notKept.styleRules.warning`, move an image dropped from a button (`normalizer.dropped`) to its own row, and set `notKept.hidden` text as `previewText`, then update the template again with `html`. Mobile or dark-mode styles are not supported yet, and Outlook-only content is not kept. Hover effects and font imports are expected to be dropped. Use this to fix or iterate on a saved template instead of creating a new one each time; for a code-only template made with `POST /smtp/templates`, use `PUT /smtp/templates/{templateId}` instead.
     *
     * Example:
     * ```php
     * $client->emailEditor->updateTemplate(
     *     1000000,
     *     new UpdateTemplateRequest([]),
     * );
     * ```
     *
     * @param int $templateId ID of the drag-and-drop template to update, as returned by `POST /smtp/template/user-templates`
     * @param UpdateTemplateRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateTemplateResponse
     */
    public function updateTemplate(int $templateId, UpdateTemplateRequest $request = new UpdateTemplateRequest(), ?array $options = null): ?UpdateTemplateResponse;
}
