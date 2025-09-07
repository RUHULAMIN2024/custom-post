import { createRoot } from 'react-dom/client';
import './style.scss';
import Style from './Components/Common/Style';
import ShowPurpose from './Components/Common/ShowPurpose';

document.addEventListener('DOMContentLoaded', () => {
	const customPostEls = document.querySelectorAll('.wp-block-racp-custom-post');
	customPostEls.forEach(customPostEl => {
		const attributes = JSON.parse(customPostEl.dataset.attributes);

		createRoot(customPostEl).render(<>
			<Style attributes={attributes} id={customPostEl.id} />
			
			<ShowPurpose  attributes={attributes} />
		</>);

		customPostEl?.removeAttribute('data-attributes');
	});
});