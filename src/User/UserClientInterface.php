<?php

namespace Brevo\User;

use Brevo\User\Requests\GetCustomRolesRequest;
use Brevo\User\Types\GetCustomRolesResponse;
use Brevo\User\Requests\CreateCustomRoleRequest;
use Brevo\User\Types\CreateCustomRoleResponse;
use Brevo\User\Types\GetCustomRoleResponse;
use Brevo\User\Requests\UpdateCustomRoleRequest;
use Brevo\User\Types\GetInvitedUsersListResponse;
use Brevo\User\Types\PutRevokeUserPermissionResponse;
use Brevo\Types\Inviteuser;
use Brevo\User\Types\InviteuserResponse;
use Brevo\User\Types\PutresendcancelinvitationRequestAction;
use Brevo\User\Types\PutresendcancelinvitationResponse;
use Brevo\User\Types\EditUserPermissionResponse;
use Brevo\User\Types\GetUserPermissionResponse;

interface UserClientInterface
{
    /**
     * Returns the custom roles of the organization. Available for enterprise sub-accounts only.
     *
     * Example:
     * ```php
     * $client->user->getCustomRoles(
     *     new GetCustomRolesRequest([]),
     * );
     * ```
     *
     * @param GetCustomRolesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetCustomRolesResponse
     */
    public function getCustomRoles(GetCustomRolesRequest $request = new GetCustomRolesRequest(), ?array $options = null): ?GetCustomRolesResponse;

    /**
     * Creates a custom role. Available for enterprise sub-accounts only. Permissions on product areas the organization cannot use are rejected with `invalid_privileges`.
     *
     * Example:
     * ```php
     * $client->user->createCustomRole(
     *     new CreateCustomRoleRequest([
     *         'name' => 'Campaign manager',
     *     ]),
     * );
     * ```
     *
     * @param CreateCustomRoleRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateCustomRoleResponse
     */
    public function createCustomRole(CreateCustomRoleRequest $request, ?array $options = null): ?CreateCustomRoleResponse;

    /**
     * Returns a custom role and its permissions. Available for enterprise sub-accounts only.
     *
     * Example:
     * ```php
     * $client->user->getCustomRole(
     *     'roleId',
     * );
     * ```
     *
     * @param string $roleId ID of the role.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetCustomRoleResponse
     */
    public function getCustomRole(string $roleId, ?array $options = null): ?GetCustomRoleResponse;

    /**
     * Replaces the name and permissions of a custom role. Available for enterprise sub-accounts only. Permissions on product areas the organization cannot use are rejected with `invalid_privileges`.
     *
     * Example:
     * ```php
     * $client->user->updateCustomRole(
     *     'roleId',
     *     new UpdateCustomRoleRequest([
     *         'name' => 'Campaign manager',
     *     ]),
     * );
     * ```
     *
     * @param string $roleId ID of the role.
     * @param UpdateCustomRoleRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     */
    public function updateCustomRole(string $roleId, UpdateCustomRoleRequest $request, ?array $options = null): void;

    /**
     * Deletes a custom role. A role assigned to users or pending invitations cannot be deleted. Available for enterprise sub-accounts only.
     *
     * Example:
     * ```php
     * $client->user->deleteCustomRole(
     *     'roleId',
     * );
     * ```
     *
     * @param string $roleId ID of the role.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     */
    public function deleteCustomRole(string $roleId, ?array $options = null): void;

    /**
     * Retrieves the list of all users associated with your organization, including both active and pending invited users. Each user entry includes their email address, owner status, current invitation status, and feature access levels for marketing, CRM, and conversations.
     *
     * Example:
     * ```php
     * $client->user->getInvitedUsersList();
     * ```
     *
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetInvitedUsersListResponse
     */
    public function getInvitedUsersList(?array $options = null): ?GetInvitedUsersListResponse;

    /**
     * Revokes all permissions for an invited user in the organization, effectively removing their access to the platform. If the user''s plan change generated credit notes, they are returned in the response for billing reconciliation.
     *
     * Example:
     * ```php
     * $client->user->putRevokeUserPermission(
     *     'email',
     * );
     * ```
     *
     * @param string $email Email of the invited user.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PutRevokeUserPermissionResponse
     */
    public function putRevokeUserPermission(string $email, ?array $options = null): ?PutRevokeUserPermissionResponse;

    /**
     * `Feature` - A Feature represents a specific functionality like Email
     * campaign, Deals, Calls, Automations, etc. on Brevo. While inviting a user,
     * determine which feature you want to manage access to. You must specify the
     * feature accurately to avoid errors. `Permission` - A Permission defines the
     * level of access or control a user has over a specific feature. While
     * inviting user, decide on the permission level required for the selected
     * feature. Make sure the chosen permission is related to the selected feature.
     * Features and their respective permissions are as below: - `email_campaigns`:
     *   - "create_edit_delete"
     *   - "send_schedule_suspend"
     * - `sms_campaigns`:
     *   - "create_edit_delete"
     *   - "send_schedule_suspend"
     * - `contacts`:
     *   - "view"
     *   - "create_edit_delete"
     *   - "import"
     *   - "export"
     *   - "list_and_attributes"
     *   - "forms"
     * - `templates`:
     *   - "create_edit_delete"
     *   - "activate_deactivate"
     * - `workflows`:
     *   - "create_edit_delete"
     *   - "activate_deactivate_pause"
     *   - "settings"
     * - `landing_pages`:
     *   - "all"
     * - `transactional_emails`:
     *   - "settings"
     *   - "logs"
     * - `smtp_api`:
     *   - "smtp"
     *   - "api_keys"
     *   - "authorized_ips"
     * - `user_management`:
     *   - "all"
     * - `sales_platform`:
     *   - "create_edit_deals"
     *   - "delete_deals"
     *   - "manage_others_deals_tasks"
     *   - "reports"
     *   - "settings"
     * - `phone`:
     *   - "all"
     * - `conversations`:
     *   - "access"
     *   - "assign"
     *   - "configure"
     * - `senders_domains_dedicated_ips`:
     *   - "senders_management"
     *   - "domains_management"
     *   - "dedicated_ips_management"
     * - `push_notifications`:
     *   - "view"
     *   - "create_edit_delete"
     *   - "send"
     *   - "settings"
     * - `companies`:
     *   - "manage_owned_companies"
     *   - "manage_other_companies"
     *   - "settings"
     * **Note**: - If `all_features_access: false` then only privileges are
     * required otherwise if `true` then it's assumed that all permissions will be
     * there for the invited user. - The availability of feature and its permission
     * depends on your current plan. Please select the features and permissions
     * accordingly.
     *
     * Example:
     * ```php
     * $client->user->inviteuser(
     *     new Inviteuser([
     *         'allFeaturesAccess' => true,
     *         'email' => 'inviteuser@example.com',
     *         'privileges' => [
     *             new InviteuserPrivilegesItem([]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param Inviteuser $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?InviteuserResponse
     */
    public function inviteuser(Inviteuser $request, ?array $options = null): ?InviteuserResponse;

    /**
     * Resends or cancels a pending invitation for a user in the organization, depending on the action path parameter. Use `resend` to send a new invitation email to the user, or `cancel` to revoke the pending invitation entirely and remove the user''s pending access.
     *
     * Example:
     * ```php
     * $client->user->putresendcancelinvitation(
     *     PutresendcancelinvitationRequestAction::Resend->value,
     *     'email',
     * );
     * ```
     *
     * @param value-of<PutresendcancelinvitationRequestAction> $action action
     * @param string $email Email of the invited user.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PutresendcancelinvitationResponse
     */
    public function putresendcancelinvitation(string $action, string $email, ?array $options = null): ?PutresendcancelinvitationResponse;

    /**
     * `Feature` - A Feature represents a specific functionality like Email
     * campaign, Deals, Calls, Automations, etc. on Brevo. While inviting a user,
     * determine which feature you want to manage access to. You must specify the
     * feature accurately to avoid errors. `Permission` - A Permission defines the
     * level of access or control a user has over a specific feature. While
     * inviting user, decide on the permission level required for the selected
     * feature. Make sure the chosen permission is related to the selected feature.
     * Features and their respective permissions are as below: - `email_campaigns`:
     *   - "create_edit_delete"
     *   - "send_schedule_suspend"
     * - `sms_campaigns`:
     *   - "create_edit_delete"
     *   - "send_schedule_suspend"
     * - `contacts`:
     *   - "view"
     *   - "create_edit_delete"
     *   - "import"
     *   - "export"
     *   - "list_and_attributes"
     *   - "forms"
     * - `templates`:
     *   - "create_edit_delete"
     *   - "activate_deactivate"
     * - `workflows`:
     *   - "create_edit_delete"
     *   - "activate_deactivate_pause"
     *   - "settings"
     * - `landing_pages`:
     *   - "all"
     * - `transactional_emails`:
     *   - "settings"
     *   - "logs"
     * - `smtp_api`:
     *   - "smtp"
     *   - "api_keys"
     *   - "authorized_ips"
     * - `user_management`:
     *   - "all"
     * - `sales_platform`:
     *   - "create_edit_deals"
     *   - "delete_deals"
     *   - "manage_others_deals_tasks"
     *   - "reports"
     *   - "settings"
     * - `phone`:
     *   - "all"
     * - `conversations`:
     *   - "access"
     *   - "assign"
     *   - "configure"
     * - `senders_domains_dedicated_ips`:
     *   - "senders_management"
     *   - "domains_management"
     *   - "dedicated_ips_management"
     * - `push_notifications`:
     *   - "view"
     *   - "create_edit_delete"
     *   - "send"
     *   - "settings"
     * - `companies`:
     *   - "manage_owned_companies"
     *   - "manage_other_companies"
     *   - "settings"
     * **Note**: - The privileges array remains the same as in the send invitation;
     * the user simply needs to provide the permissions that need to be updated. -
     * The availability of feature and its permission depends on your current plan.
     * Please select the features and permissions accordingly.
     *
     * Example:
     * ```php
     * $client->user->editUserPermission(
     *     new Inviteuser([
     *         'allFeaturesAccess' => true,
     *         'email' => 'inviteuser@example.com',
     *         'privileges' => [
     *             new InviteuserPrivilegesItem([]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param Inviteuser $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EditUserPermissionResponse
     */
    public function editUserPermission(Inviteuser $request, ?array $options = null): ?EditUserPermissionResponse;

    /**
     * Retrieves the granular feature-level permissions assigned to a specific user in the organization, identified by their email address. The response includes the user''s current status (active or pending) and a detailed list of privileges specifying which features and permission levels are granted.
     *
     * Example:
     * ```php
     * $client->user->getUserPermission(
     *     'email',
     * );
     * ```
     *
     * @param string $email Email of the invited user.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetUserPermissionResponse
     */
    public function getUserPermission(string $email, ?array $options = null): ?GetUserPermissionResponse;
}
