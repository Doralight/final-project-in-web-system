<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function user(): ?array { return $_SESSION['user'] ?? null; }
function logged_in(): bool { return user() !== null; }
function require_login(): void { if (!logged_in()) { header('Location: login.php'); exit; } }
function has_role(array $roles): bool { return logged_in() && in_array(user()['role'], $roles, true); }
function require_role(array $roles): void { require_login(); if (!has_role($roles)) { http_response_code(403); exit('You do not have permission to access this page.'); } }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if (!hash_equals(csrf_token(), $_POST['csrf'] ?? '')) { http_response_code(419); exit('Invalid request token. Refresh and try again.'); } }
function flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function get_flash(): ?array { $f=$_SESSION['flash']??null; unset($_SESSION['flash']); return $f; }
function log_action(PDO $pdo, string $action, string $details=''): void { $s=$pdo->prepare('INSERT INTO audit_logs(user_id,action,details,ip_address) VALUES(?,?,?,?)'); $s->execute([user()['id']??null,$action,$details,$_SERVER['REMOTE_ADDR']??'']); }
function notify(PDO $pdo, int $userId, ?int $findingId, string $message): void { $s=$pdo->prepare('INSERT INTO notifications(user_id,finding_id,message) VALUES(?,?,?)'); $s->execute([$userId,$findingId,$message]); }
function finding_access(PDO $pdo, int $id): array {
 $s=$pdo->prepare('SELECT f.*,u.name unit_name,au.title audit_title,usr.full_name auditee_name FROM findings f JOIN units u ON u.id=f.unit_id LEFT JOIN audits au ON au.id=f.audit_id LEFT JOIN users usr ON usr.id=f.auditee_id WHERE f.id=?'); $s->execute([$id]); $f=$s->fetch();
 if (!$f) { http_response_code(404); exit('Finding not found.'); }
 if (user()['role']==='auditee' && (int)$f['auditee_id'] !== (int)user()['id']) { http_response_code(403); exit('This finding is not assigned to your account.'); }
 if (user()['role']==='iqa' && user()['unit_id'] && (int)$f['unit_id'] !== (int)user()['unit_id']) { /* IQA may monitor across units */ }
 return $f;
}
function can_manage(): bool { return has_role(['admin','iqa','auditor','lead_auditor']); }
function stage_label(string $stage): string { $labels=['A'=>'For Auditee Completion','B'=>'For Auditor Review','C'=>'With Auditor Comment','D'=>'Ongoing Implementation','E'=>'No Supporting Documents','F'=>'For Verification by Auditor','G'=>'With Auditor Comment After Verification','H'=>'For Lead Auditor Approval','I'=>'With Lead Auditor Comment','CLOSED'=>'Closed NC']; return $labels[$stage]??$stage; }
function set_stage(PDO $pdo, int $findingId, string $to, string $status, string $action, string $remarks=''): void {
 $s=$pdo->prepare('SELECT current_stage FROM findings WHERE id=?'); $s->execute([$findingId]); $from=$s->fetchColumn();
 $closed=$to==='CLOSED' ? date('Y-m-d H:i:s') : null;
 $u=$pdo->prepare('UPDATE findings SET current_stage=?,status=?,closed_at=? WHERE id=?'); $u->execute([$to,$status,$closed,$findingId]);
 $h=$pdo->prepare('INSERT INTO workflow_history(finding_id,from_stage,to_stage,action,remarks,actor_id) VALUES(?,?,?,?,?,?)'); $h->execute([$findingId,$from,$to,$action,$remarks,user()['id']]);
}
function money_date($date): string { return $date ? date('M j, Y',strtotime($date)) : '—'; }
