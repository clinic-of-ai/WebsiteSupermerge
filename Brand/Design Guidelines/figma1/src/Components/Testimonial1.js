import React from 'react'
import './Testimonial1.css'
import ImgAsset from '../public'
export default function Testimonial1 () {
	return (
		<div className='Testimonial1_Testimonial1'>
			<div className='Content'>
				<div className='WebflowBlack'>
					<img className='Vector' src = {ImgAsset.Testimonial1_Vector} />
				</div>
				<span className='LoremipsumdolorsitametconsecteturadipiscingelitSuspendissevariusenimineroselementumtristiqueDuiscursusmiquisviverraornareerosdolorinterdumnullautcommododiamliberovitaeerat'>"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat."</span>
				<div className='Avatar'><div className='AvatarImage' style={{backgroundImage: `url(${ImgAsset.Testimonial1_AvatarImage})`}}/>
					<div className='AvatarContent'>
						<span className='NameSurname'>Name Surname</span>
						<span className='PositionCompanyname'>Position, Company name</span>
					</div>
				</div>
			</div>
		</div>
	)
}