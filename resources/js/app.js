import { setUpAvatars } from './avatar';
import { setUpClocks } from './clock';
import { setUpHeader } from './header';
import { setUpInstallSuggestion } from './install';
import { setUpPhone } from './phone';
import { setUpReveals } from './reveal';
import { setUpThemeToggle } from './theme';

setUpThemeToggle();
setUpHeader();
setUpReveals();
setUpPhone();
setUpClocks();
setUpAvatars();
setUpInstallSuggestion();

// Tells the CSS that scroll reveals are handled, so its fallback stays off.
document.documentElement.dataset.motionReady = '';
