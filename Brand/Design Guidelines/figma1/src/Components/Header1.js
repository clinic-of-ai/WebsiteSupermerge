import React from 'react'
import './Header1.css'
import ImgAsset from '../public'
import undefined from "./undefined"
export default function Header1 () {
	return (
		<div className='Header1_Header1'>
			<div className='Column'>
				<div className='Content'>
					<span className='Mediumlengthheroheadlinegoeshere'>Medium length hero headline goes here</span>
					<span className='LoremipsumdolorsitametconsecteturadipiscingelitSuspendissevariusenimineroselementumtristiqueDuiscursusmiquisviverraornareerosdolorinterdumnullautcommododiamliberovitaeerat'>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat.</span>
				</div>
				<div className='Actions'>
					<undefined className='Button'/>
					<undefined className='Button_1'/>
				</div>
			</div>
			<img className='PlaceholderImage' src = {ImgAsset.Header1_PlaceholderImage} />
		</div>
	)
}