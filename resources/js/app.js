import { setUpAvatars } from './avatar';
import { setUpClocks } from './clock';
import { setUpHeader } from './header';
import { setUpPhone } from './phone';
import { setUpReveals } from './reveal';
import { setUpThemeToggle } from './theme';

setUpThemeToggle();
setUpHeader();
setUpReveals();
setUpPhone();
setUpClocks();
setUpAvatars();

// Tells the CSS that scroll reveals are handled, so its fallback stays off.
document.documentElement.dataset.motionReady = '';
