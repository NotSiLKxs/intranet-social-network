<?php
$page_title = 'Inbox';
include('header.php');
include('session.php');

$friends = fetch_friends($conn, $session_id);
$conversationSummaryMap = fetch_message_conversation_summaries($conn, $session_id);
$contacts = build_message_contacts($conn, $session_id, $friends, $conversationSummaryMap);
$contactMap = array();

foreach ($contacts as $contact) {
    $contactMap[(int) $contact['friend_member_id']] = $contact;
}

$selectedRecipient = request_int($_GET, 'recipient');

if ($selectedRecipient !== null && !isset($contactMap[$selectedRecipient])) {
    $selectedRecipient = null;
}

if ($selectedRecipient === null && $contacts) {
    $selectedRecipient = (int) $contacts[0]['friend_member_id'];
}

if ($selectedRecipient !== null) {
    mark_conversation_read($conn, $session_id, $selectedRecipient);
    $conversationSummaryMap = fetch_message_conversation_summaries($conn, $session_id);
    $contacts = build_message_contacts($conn, $session_id, $friends, $conversationSummaryMap);
    $contactMap = array();

    foreach ($contacts as $contact) {
        $contactMap[(int) $contact['friend_member_id']] = $contact;
    }
}

$selectedContact = $selectedRecipient !== null && isset($contactMap[$selectedRecipient])
    ? $contactMap[$selectedRecipient]
    : null;

$threadMessages = array();

if ($selectedContact) {
    $threadMessages = fetch_conversation_messages($conn, $session_id, (int) $selectedContact['friend_member_id']);
}

$stats = fetch_member_stats($conn, $session_id);
$activeConversations = 0;

foreach ($contacts as $contact) {
    if ($contact['has_messages']) {
        $activeConversations++;
    }
}
?>
<body class="app-page">
<?php include('navbar.php'); ?>
<main class="app-page-shell">
  <div class="container">
    <section class="page-hero">
      <div class="page-hero-grid">
        <div>
          <span class="eyebrow">Private Communication</span>
          <h1 class="hero-title">Keep direct conversations readable, organized, and easy to continue.</h1>
          <p class="hero-copy">The inbox now runs on teammate threads instead of disconnected one-off notes. Review both sides of each conversation, track unread items, keep local drafts per contact, and filter long histories without leaving the page.</p>
        </div>
        <div class="hero-stat-panel">
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Unread</span>
              <span class="metric-card-icon"><?php echo app_icon('envelope'); ?></span>
            </div>
            <strong><?php echo (int) $stats['messages']; ?></strong>
            <p>Need review</p>
          </article>
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Threads</span>
              <span class="metric-card-icon"><?php echo app_icon('group'); ?></span>
            </div>
            <strong><?php echo (int) $activeConversations; ?></strong>
            <p>Active chats</p>
          </article>
        </div>
      </div>
    </section>

    <?php render_flash('message_success', 'success'); ?>
    <?php render_flash('message_error', 'danger'); ?>

    <div class="message-layout message-layout--workspace">
      <aside class="surface-card conversation-panel">
        <div class="section-heading">
          <div>
            <h2>Contacts</h2>
            <p>Open a teammate thread, search your list, and jump back into the right conversation faster.</p>
          </div>
        </div>
        <?php if (!$contacts) { ?>
          <div class="empty-state">
            <h3>No contacts yet</h3>
            <p>Add teammates to your network first, then come back here to start direct conversations.</p>
            <a class="btn btn-success" href="search.php"><?php echo app_icon('search'); ?> Find teammates</a>
          </div>
        <?php } else { ?>
          <div class="panel-search">
            <label class="sr-only" for="conversation-filter">Search contacts</label>
            <input id="conversation-filter" class="panel-search-input" type="search" placeholder="Filter contacts, roles, or previews" autocomplete="off" spellcheck="false">
            <span class="panel-search-status" data-contact-filter-status>Showing all contacts</span>
          </div>

          <div class="conversation-list">
            <?php foreach ($contacts as $contact) { ?>
              <?php
              $contactId = (int) $contact['friend_member_id'];
              $displayName = trim($contact['firstname'] . ' ' . $contact['lastname']);
              $headline = member_headline($contact);
              $presenceLabel = $contact['is_connected']
                  ? format_presence_status($contact['last_seen_at'])
                  : 'Not in your current network';
              $presenceClass = $contact['is_connected'] && is_member_recently_active($contact['last_seen_at'])
                  ? ' is-online'
                  : ($contact['is_connected'] ? '' : ' is-muted');
              $isActive = $selectedRecipient !== null && (int) $selectedRecipient === $contactId;
              $searchableText = normalize_text(
                  $displayName . ' ' .
                  ($contact['username'] ?? '') . ' ' .
                  $headline . ' ' .
                  $presenceLabel . ' ' .
                  $contact['last_preview'],
                  300
              );
              ?>
              <a
                class="conversation-link<?php echo $isActive ? ' is-active' : ''; ?>"
                href="message.php?recipient=<?php echo $contactId; ?>"
                data-contact-entry
                data-contact-search="<?php echo h($searchableText); ?>"
              >
                <img src="<?php echo h(resolve_image_path($contact['image'])); ?>" alt="Conversation contact">
                <div class="conversation-copy">
                  <div class="conversation-topline">
                    <strong><?php echo h($displayName); ?></strong>
                    <span><?php echo h($contact['last_message_at'] !== '' ? format_message_timestamp_short($contact['last_message_at']) : ($contact['is_connected'] ? 'Available' : 'History')); ?></span>
                  </div>
                  <div class="conversation-subline">
                    <span class="conversation-headline"><?php echo h($headline !== 'Internal team member' ? $headline : '@' . ($contact['username'] ?? 'member')); ?></span>
                    <span class="conversation-presence<?php echo $presenceClass; ?>"><?php echo h($presenceLabel); ?></span>
                  </div>
                  <div class="conversation-bottomline">
                    <span class="conversation-preview"><?php echo h($contact['last_preview']); ?></span>
                    <?php if ((int) $contact['unread_count'] > 0) { ?>
                      <span class="conversation-badge"><?php echo (int) $contact['unread_count']; ?></span>
                    <?php } ?>
                  </div>
                </div>
              </a>
            <?php } ?>
          </div>

          <div class="empty-state empty-state--compact" data-contact-filter-empty hidden>
            <h3>No matching contacts</h3>
            <p>Try a broader name, role, or message keyword.</p>
          </div>
        <?php } ?>
      </aside>

      <section class="surface-card thread-panel">
        <?php if (!$selectedContact) { ?>
          <div class="empty-state empty-state--fill">
            <h3>Select a contact</h3>
            <p>Once you choose a teammate, the full conversation and reply area will appear here.</p>
          </div>
        <?php } else { ?>
          <?php
          $selectedName = trim($selectedContact['firstname'] . ' ' . $selectedContact['lastname']);
          $selectedHeadline = member_headline($selectedContact);
          $selectedPresence = $selectedContact['is_connected']
              ? format_presence_status($selectedContact['last_seen_at'])
              : 'Archived history only';
          $selectedPresenceClass = $selectedContact['is_connected'] && is_member_recently_active($selectedContact['last_seen_at'])
              ? ' is-online'
              : ($selectedContact['is_connected'] ? '' : ' is-muted');
          ?>
          <div class="thread-header">
            <div class="thread-person">
              <img src="<?php echo h(resolve_image_path($selectedContact['image'])); ?>" alt="Conversation avatar">
              <div>
                <strong><?php echo h($selectedName); ?></strong>
                <span><?php echo h($selectedHeadline); ?></span>
                <span class="thread-presence<?php echo $selectedPresenceClass; ?>"><?php echo h($selectedPresence); ?></span>
              </div>
            </div>
            <div class="thread-meta">
              <span class="label-tag"><?php echo app_icon('comments'); ?> Conversation</span>
              <span class="label-tag label-tag--neutral"><?php echo count($threadMessages); ?> messages</span>
              <?php if (!$selectedContact['is_connected']) { ?>
                <span class="label-tag label-tag--muted">Read only</span>
              <?php } ?>
            </div>
          </div>

          <?php if ($threadMessages) { ?>
            <div class="thread-toolbar">
              <div class="panel-search panel-search--thread">
                <label class="sr-only" for="thread-filter">Search in conversation</label>
                <input id="thread-filter" class="panel-search-input" type="search" placeholder="Search inside this conversation" autocomplete="off" spellcheck="false">
                <span class="panel-search-status" data-thread-filter-status>Showing full thread</span>
              </div>
            </div>
          <?php } ?>

          <div class="thread-history">
            <?php if (!$threadMessages) { ?>
              <div class="empty-state empty-state--fill">
                <h3>No messages exchanged yet</h3>
                <p>Send the first message to start a proper conversation thread with this teammate.</p>
              </div>
            <?php } else { ?>
              <?php $lastDayLabel = ''; ?>
              <?php foreach ($threadMessages as $row) { ?>
                <?php
                $isOwnMessage = (int) $row['sender_id'] === (int) $session_id;
                $messageDay = date('Y-m-d', strtotime((string) $row['date_sended']));
                $deliveryText = $isOwnMessage
                    ? ($row['read_at'] ? 'Seen ' . format_message_timestamp_short($row['read_at']) : 'Delivered')
                    : 'Received';
                ?>
                <?php if ($messageDay !== $lastDayLabel) { ?>
                  <div class="thread-date-divider" data-thread-divider data-thread-day="<?php echo h($messageDay); ?>">
                    <span><?php echo h(format_thread_date_label($row['date_sended'])); ?></span>
                  </div>
                  <?php $lastDayLabel = $messageDay; ?>
                <?php } ?>
                <article
                  class="thread-message<?php echo $isOwnMessage ? ' thread-message--outgoing' : ' thread-message--incoming'; ?>"
                  data-thread-message
                  data-thread-day="<?php echo h($messageDay); ?>"
                  data-thread-search="<?php echo h(normalize_text($selectedName . ' ' . ($isOwnMessage ? 'You' : $selectedName) . ' ' . $row['content'] . ' ' . $deliveryText, 1000)); ?>"
                >
                  <div class="thread-message-meta">
                    <span class="thread-message-author"><?php echo $isOwnMessage ? 'You' : h($selectedName); ?></span>
                    <span class="thread-message-time"><?php echo h(format_datetime($row['date_sended'])); ?></span>
                  </div>
                  <div class="thread-bubble"><?php echo nl2br(h($row['content'])); ?></div>
                  <div class="thread-message-tools">
                    <span class="thread-status"><?php echo h($deliveryText); ?></span>
                    <form method="post" action="delete_message.php" class="thread-delete-form">
                      <?php echo csrf_input(); ?>
                      <input type="hidden" name="id" value="<?php echo (int) $row['message_id']; ?>">
                      <input type="hidden" name="recipient" value="<?php echo (int) $selectedContact['friend_member_id']; ?>">
                      <button type="submit" class="thread-delete-button">Hide</button>
                    </form>
                  </div>
                </article>
              <?php } ?>
              <div class="empty-state empty-state--fill" data-thread-filter-empty hidden>
                <h3>No messages match this search</h3>
                <p>Clear the filter to restore the full conversation history.</p>
              </div>
            <?php } ?>
          </div>

          <div class="thread-composer">
            <div class="section-heading">
              <div>
                <h3><?php echo $selectedContact['is_connected'] ? 'Reply in thread' : 'Conversation status'; ?></h3>
                <p>
                  <?php if ($selectedContact['is_connected']) { ?>
                    Messages stay grouped by teammate so both sides of the discussion remain visible in one place.
                  <?php } else { ?>
                    This thread is still available to read, but replies are disabled until this teammate is back in your network.
                  <?php } ?>
                </p>
              </div>
            </div>

            <?php if ($selectedContact['is_connected']) { ?>
              <form method="post" action="send_message.php" class="thread-form" id="thread-form">
                <?php echo csrf_input(); ?>
                <input type="hidden" name="friend_id" value="<?php echo (int) $selectedContact['friend_member_id']; ?>">
                <div class="field-group">
                  <label for="thread-composer-input">Message</label>
                  <textarea id="thread-composer-input" name="my_message" class="my_message" maxlength="1000" placeholder="Write your reply..." required></textarea>
                </div>
                <div class="thread-form-actions">
                  <div class="thread-form-meta">
                    <span class="helper-text" data-draft-status>Drafts stay on this device until you send or clear them.</span>
                    <span class="thread-counter" data-char-counter>0 / 1000</span>
                  </div>
                  <button class="btn btn-success" type="submit"><?php echo app_icon('envelope-alt'); ?> Send reply</button>
                </div>
              </form>
            <?php } else { ?>
              <div class="empty-state empty-state--compact">
                <h3>Replies are currently disabled</h3>
                <p>Reconnect with this person from the network view if you want to continue the conversation from inside the app.</p>
              </div>
            <?php } ?>
          </div>
        <?php } ?>
      </section>
    </div>
  </div>
</main>
<?php include('footer.php'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var contactFilter = document.getElementById('conversation-filter');
  var contactEntries = Array.prototype.slice.call(document.querySelectorAll('[data-contact-entry]'));
  var contactStatus = document.querySelector('[data-contact-filter-status]');
  var contactEmpty = document.querySelector('[data-contact-filter-empty]');

  var updateContactFilter = function () {
    if (!contactFilter || contactEntries.length === 0) {
      return;
    }

    var query = contactFilter.value.trim().toLowerCase();
    var visibleCount = 0;

    contactEntries.forEach(function (entry) {
      var haystack = (entry.getAttribute('data-contact-search') || '').toLowerCase();
      var matches = query === '' || haystack.indexOf(query) !== -1;
      entry.hidden = !matches;

      if (matches) {
        visibleCount++;
      }
    });

    if (contactEmpty) {
      contactEmpty.hidden = visibleCount !== 0;
    }

    if (contactStatus) {
      if (query === '') {
        contactStatus.textContent = 'Showing ' + visibleCount + ' contact' + (visibleCount === 1 ? '' : 's');
      } else {
        contactStatus.textContent = visibleCount + ' match' + (visibleCount === 1 ? '' : 'es') + ' for "' + query + '"';
      }
    }
  };

  if (contactFilter) {
    contactFilter.addEventListener('input', updateContactFilter);
    updateContactFilter();
  }

  var threadFilter = document.getElementById('thread-filter');
  var threadMessages = Array.prototype.slice.call(document.querySelectorAll('[data-thread-message]'));
  var threadDividers = Array.prototype.slice.call(document.querySelectorAll('[data-thread-divider]'));
  var threadStatus = document.querySelector('[data-thread-filter-status]');
  var threadEmpty = document.querySelector('[data-thread-filter-empty]');

  var updateThreadFilter = function () {
    if (!threadFilter || threadMessages.length === 0) {
      return;
    }

    var query = threadFilter.value.trim().toLowerCase();
    var visibleCount = 0;

    threadMessages.forEach(function (message) {
      var haystack = (message.getAttribute('data-thread-search') || '').toLowerCase();
      var matches = query === '' || haystack.indexOf(query) !== -1;
      message.hidden = !matches;

      if (matches) {
        visibleCount++;
      }
    });

    threadDividers.forEach(function (divider) {
      var dayKey = divider.getAttribute('data-thread-day');
      var hasVisibleMessage = threadMessages.some(function (message) {
        return !message.hidden && message.getAttribute('data-thread-day') === dayKey;
      });

      divider.hidden = !hasVisibleMessage;
    });

    if (threadEmpty) {
      threadEmpty.hidden = query === '' || visibleCount !== 0;
    }

    if (threadStatus) {
      if (query === '') {
        threadStatus.textContent = 'Showing full thread';
      } else {
        threadStatus.textContent = visibleCount + ' message' + (visibleCount === 1 ? '' : 's') + ' match "' + query + '"';
      }
    }
  };

  if (threadFilter) {
    threadFilter.addEventListener('input', updateThreadFilter);
    updateThreadFilter();
  }

  var composer = document.getElementById('thread-composer-input');
  var threadForm = document.getElementById('thread-form');
  var draftStatus = document.querySelector('[data-draft-status]');
  var charCounter = document.querySelector('[data-char-counter]');
  var draftKey = 'insidelink-thread-draft-<?php echo (int) $session_id; ?>-<?php echo $selectedContact ? (int) $selectedContact['friend_member_id'] : 0; ?>';

  var syncCounter = function () {
    if (composer && charCounter) {
      charCounter.textContent = composer.value.length + ' / 1000';
    }
  };

  if (composer && threadForm) {
    try {
      if (window.localStorage && composer.value.trim() === '') {
        var storedDraft = window.localStorage.getItem(draftKey);

        if (storedDraft) {
          composer.value = storedDraft;

          if (draftStatus) {
            draftStatus.textContent = 'Draft restored on this device.';
          }
        }
      }
    } catch (error) {
    }

    syncCounter();

    composer.addEventListener('input', function () {
      syncCounter();

      try {
        if (!window.localStorage) {
          return;
        }

        if (composer.value.trim() === '') {
          window.localStorage.removeItem(draftKey);

          if (draftStatus) {
            draftStatus.textContent = 'Drafts stay on this device until you send or clear them.';
          }

          return;
        }

        window.localStorage.setItem(draftKey, composer.value);

        if (draftStatus) {
          draftStatus.textContent = 'Draft saved on this device.';
        }
      } catch (error) {
      }
    });

    threadForm.addEventListener('submit', function () {
      try {
        if (window.localStorage) {
          window.localStorage.removeItem(draftKey);
        }
      } catch (error) {
      }
    });
  }
});
</script>
</body>
</html>
