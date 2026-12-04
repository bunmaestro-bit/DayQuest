<?php
logout_user();
flash('success', 'You have been signed out.');
redirect(page_url('login'));
